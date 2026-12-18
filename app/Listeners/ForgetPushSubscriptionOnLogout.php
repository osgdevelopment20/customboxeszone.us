<?php

namespace App\Listeners;

use App\Models\PushSubscription;
use Illuminate\Auth\Events\Logout;

/**
 * Signing out turns dashboard alerts off in that browser, so the next person
 * to use a shared computer doesn't receive the previous user's alerts.
 * The browser's endpoint is remembered in the session when alerts are turned
 * on (PushSubscriptionController::store); the session is still readable here.
 */
class ForgetPushSubscriptionOnLogout
{
    public function handle(Logout $event): void
    {
        $hash = session('push_endpoint_hash');

        if ($event->user && $hash) {
            PushSubscription::where('user_id', $event->user->getAuthIdentifier())
                ->where('endpoint_hash', $hash)
                ->delete();
        }
    }
}
