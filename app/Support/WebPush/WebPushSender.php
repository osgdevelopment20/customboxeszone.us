<?php

namespace App\Support\WebPush;

use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Sends encrypted Web Push messages straight to the browsers' push services,
 * in parallel, using the VAPID keys from config/webpush.php.
 */
class WebPushSender implements PushSender
{
    public function send(iterable $subscriptions, array $payload): array
    {
        $result = ['sent' => [], 'gone' => []];
        $config = config('webpush');

        if (empty($config['public_key']) || empty($config['private_key'])) {
            Log::warning('Dashboard alert not sent: VAPID keys are not configured (php artisan webpush:vapid).');

            return $result;
        }

        $body = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $requests = [];
        $authorizations = [];

        foreach ($subscriptions as $subscription) {
            try {
                // One VAPID token per push service, reused across its subscriptions.
                $audience = WebPushCrypto::audience($subscription->endpoint);
                $authorizations[$audience] ??= WebPushCrypto::vapidAuthorization(
                    $subscription->endpoint,
                    $config['public_key'],
                    $config['private_key'],
                    $config['subject'],
                    time() + 12 * 3600,
                );

                $requests[$subscription->id] = [
                    'endpoint' => $subscription->endpoint,
                    'body' => WebPushCrypto::encrypt($body, $subscription->public_key, $subscription->auth_token),
                    'authorization' => $authorizations[$audience],
                ];
            } catch (Throwable $e) {
                Log::warning("Dashboard alert: subscription {$subscription->id} skipped: {$e->getMessage()}");
            }
        }

        if (! $requests) {
            return $result;
        }

        $responses = Http::pool(function (Pool $pool) use ($requests, $config) {
            foreach ($requests as $id => $request) {
                $pool->as((string) $id)
                    ->timeout(5)
                    ->withHeaders([
                        'Authorization' => $request['authorization'],
                        'Content-Encoding' => 'aes128gcm',
                        'TTL' => (string) $config['ttl'],
                        'Urgency' => 'high',
                    ])
                    ->withBody($request['body'], 'application/octet-stream')
                    ->post($request['endpoint']);
            }
        });

        foreach ($responses as $id => $response) {
            if ($response instanceof Response && $response->successful()) {
                $result['sent'][] = (int) $id;
            } elseif ($response instanceof Response && in_array($response->status(), [404, 410], true)) {
                $result['gone'][] = (int) $id;
            } else {
                $reason = $response instanceof Response
                    ? 'HTTP ' . $response->status() . ' ' . mb_substr($response->body(), 0, 200)
                    : ($response instanceof Throwable ? $response->getMessage() : 'no response');
                Log::warning("Dashboard alert: push to subscription {$id} failed: {$reason}");
            }
        }

        return $result;
    }
}
