<?php

namespace App\Support\WebPush;

use App\Models\PushSubscription;

interface PushSender
{
    /**
     * Deliver $payload (JSON-encoded for the service worker) to each subscription.
     *
     * @param  iterable<PushSubscription>  $subscriptions
     * @param  array<string, mixed>  $payload
     * @return array{sent: int[], gone: int[]} subscription ids delivered, and ids the
     *                                         push service says no longer exist
     */
    public function send(iterable $subscriptions, array $payload): array;
}
