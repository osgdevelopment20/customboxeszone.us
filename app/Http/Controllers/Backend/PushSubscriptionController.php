<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\PushSubscription;
use App\Support\AdminAlerts;
use App\Support\WebPush\WebPushCrypto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Turns dashboard alerts on/off for the signed-in user's current browser.
 */
class PushSubscriptionController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'endpoint' => 'required|string|url|max:2048',
            'keys.p256dh' => 'required|string|max:128',
            'keys.auth' => 'required|string|max:64',
        ]);

        if (! $this->isAllowedEndpoint($data['endpoint'])) {
            throw ValidationException::withMessages(['endpoint' => 'This browser\'s push service is not supported.']);
        }
        if (! WebPushCrypto::validSubscriptionKeys($data['keys']['p256dh'], $data['keys']['auth'])) {
            throw ValidationException::withMessages(['keys' => 'The browser sent invalid subscription keys.']);
        }

        // A browser keeps its endpoint across logins, so the row moves to
        // whoever turned alerts on most recently.
        PushSubscription::updateOrCreate(
            ['endpoint_hash' => PushSubscription::hashEndpoint($data['endpoint'])],
            [
                'user_id' => $request->user()->id,
                'endpoint' => $data['endpoint'],
                'public_key' => $data['keys']['p256dh'],
                'auth_token' => $data['keys']['auth'],
                'user_agent' => Str::limit((string) $request->userAgent(), 250, ''),
            ],
        );

        return response()->json(['subscribed' => true]);
    }

    public function destroy(Request $request): JsonResponse
    {
        $data = $request->validate(['endpoint' => 'required|string|max:2048']);

        $request->user()->pushSubscriptions()
            ->where('endpoint_hash', PushSubscription::hashEndpoint($data['endpoint']))
            ->delete();

        return response()->json(['subscribed' => false]);
    }

    public function test(Request $request, AdminAlerts $alerts): JsonResponse
    {
        $sent = $alerts->sendTest($request->user());

        return response()->json(['sent' => $sent], $sent ? 200 : 422);
    }

    private function isAllowedEndpoint(string $endpoint): bool
    {
        $parts = parse_url($endpoint);

        if (($parts['scheme'] ?? null) !== 'https' || empty($parts['host']) || isset($parts['user']) || isset($parts['port'])) {
            return false;
        }

        $host = strtolower($parts['host']);

        foreach (config('webpush.allowed_hosts', []) as $allowed) {
            if ($host === $allowed || str_ends_with($host, '.' . $allowed)) {
                return true;
            }
        }

        return false;
    }
}
