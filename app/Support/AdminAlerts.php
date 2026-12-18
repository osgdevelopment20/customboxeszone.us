<?php

namespace App\Support;

use App\Models\CartOrder;
use App\Models\PushSubscription;
use App\Models\Quote;
use App\Models\User;
use App\Models\VariationQuote;
use App\Support\WebPush\PushSender;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

/**
 * Browser alerts to dashboard staff when a customer submits a Query, Order
 * or Cart Order. Only users who can open that list are alerted.
 */
class AdminAlerts
{
    public function __construct(private PushSender $sender)
    {
    }

    /**
     * Send after the response has gone back to the customer, so a slow push
     * service never delays their thank-you page. Never throws.
     */
    public function notifyAfterResponse(Model $record): void
    {
        app()->terminating(fn () => $this->notify($record));
    }

    /**
     * Alert everyone allowed to see $record. Never throws: an alert failing
     * must not affect the submission it's about.
     */
    public function notify(Model $record): void
    {
        try {
            $key = SubmissionTypes::keyFor($record);
            $payload = $key ? $this->payloadFor($record) : null;

            if (! $payload) {
                return;
            }

            // Same checks the dashboard applies: can still sign in to it, and can open this list.
            $permission = SubmissionTypes::all()[$key]['permission'];
            $subscriptions = PushSubscription::query()
                ->whereIn('user_id', User::permission($permission)->select('users.id'))
                ->with('user')
                ->get()
                ->filter(fn (PushSubscription $s) => $s->user && $s->user->can('view-dashboard') && $s->user->can($permission))
                ->values();

            $this->deliver($subscriptions, $payload);
        } catch (Throwable $e) {
            Log::warning('Dashboard alert failed: ' . $e->getMessage());
        }
    }

    /**
     * A test alert to one user's browsers. Returns how many were delivered.
     */
    public function sendTest(User $user): int
    {
        return $this->deliver($user->pushSubscriptions()->get(), [
            'title' => 'Dashboard alerts are on',
            'body' => 'New queries and orders will show up like this.',
            'url' => route('dashboard.home'),
            'tag' => 'test-alert',
        ]);
    }

    /**
     * The notification shown for $record, or null when it isn't one we alert on.
     *
     * @return array{title: string, body: string, url: string, tag: string}|null
     */
    public function payloadFor(Model $record): ?array
    {
        $key = SubmissionTypes::keyFor($record);

        if (! $key) {
            return null;
        }

        foreach (SubmissionTypes::all()[$key]['where'] ?? [] as $column => $value) {
            if ($record->getAttribute($column) !== $value) {
                return null;
            }
        }

        $name = Str::limit(trim((string) $record->name) ?: 'A customer', 60);

        if ($record instanceof CartOrder) {
            $title = 'New cart order #' . $record->order_number;
            $body = $name . ' · ' . $record->items_count . ' ' . Str::plural('item', (int) $record->items_count)
                . ', ' . number_format((int) $record->total_quantity) . ' units';
        } elseif ($record instanceof VariationQuote) {
            $title = 'New order from ' . $name;
            $product = optional($record->product)->product_name;
            $body = trim(($product ? $product . ' · ' : '') . 'Qty ' . $record->quantity);
        } elseif ($record instanceof Quote) {
            $title = 'New query from ' . $name;
            $what = $record->product_name ?: $record->box_style;
            $body = collect([$what, $record->quantity ? 'Qty ' . $record->quantity : null])->filter()->implode(' · ')
                ?: 'Open the dashboard to see the details.';
        } else {
            return null;
        }

        return [
            'title' => $title,
            'body' => Str::limit($body, 160),
            'url' => SubmissionTypes::recordUrl($record),
            'tag' => $key . '-' . $record->getKey(),
        ];
    }

    private function deliver($subscriptions, array $payload): int
    {
        if ($subscriptions->isEmpty()) {
            return 0;
        }

        $result = $this->sender->send($subscriptions, $payload);

        if ($result['gone']) {
            PushSubscription::whereIn('id', $result['gone'])->delete();
        }
        if ($result['sent']) {
            PushSubscription::whereIn('id', $result['sent'])->update(['last_used_at' => now()]);
        }

        return count($result['sent']);
    }
}
