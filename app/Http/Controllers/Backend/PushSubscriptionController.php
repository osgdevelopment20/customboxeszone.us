<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\PushSubscription;
use App\Support\AdminAlerts;
use App\Support\WebPush\WebPushCrypto;
use Illuminate\Database\QueryException;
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

        $hash = PushSubscription::hashEndpoint($data['endpoint']);

        // The browser script only sends this for the user who turned alerts
        // on in this browser (another user must opt in themselves), so an
        // existing row moving here means this user just opted in on it.
        $attributes = [
            'user_id' => $request->user()->id,
            'endpoint' => $data['endpoint'],
            'public_key' => $data['keys']['p256dh'],
            'auth_token' => $data['keys']['auth'],
            'user_agent' => Str::limit((string) $request->userAgent(), 250, ''),
        ];

        try {
            PushSubscription::updateOrCreate(['endpoint_hash' => $hash], $attributes);
        } catch (QueryException $e) {
            // Several dashboard tabs opening at once can race to insert the
            // same browser; the loser just updates the row the winner made.
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            PushSubscription::where('endpoint_hash', $hash)->update($attributes);
        }

        // Lets logout turn alerts off for this browser (ForgetPushSubscriptionOnLogout).
        $request->session()->put('push_endpoint_hash', $hash);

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

        if (! $sent) {
            return response()->json([
                'sent' => 0,
                'message' => 'No browser accepted it. Turn alerts off and on again, then retry.',
            ], 422);
        }

        return response()->json(['sent' => $sent]);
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
