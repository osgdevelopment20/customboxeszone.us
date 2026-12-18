<?php

namespace Tests\Feature;

use App\Models\CartOrder;
use App\Models\PushSubscription;
use App\Models\Quote;
use App\Models\User;
use App\Models\VariationQuote;
use App\Support\AdminAlerts;
use App\Support\WebPush\PushSender;
use App\Support\WebPush\WebPushCrypto;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class AdminAlertsTest extends TestCase
{
    use DatabaseTransactions;

    private FakePushSender $sender;

    protected function setUp(): void
    {
        parent::setUp();
        $this->sender = new FakePushSender();
        $this->app->instance(PushSender::class, $this->sender);
    }

    public function test_new_query_alerts_only_users_who_can_open_queries()
    {
        $allowed = $this->subscribe($this->userWith(['view-dashboard', 'manage-queries']));
        $ordersOnly = $this->subscribe($this->userWith(['view-dashboard', 'manage-orders']));

        $quote = Quote::create(['name' => 'Jane Doe', 'email' => 'j@example.com', 'phone' => '1', 'box_style' => 'Mailer Box', 'quantity' => 500]);
        $this->app->terminate(); // alerts go out after the response

        $this->assertCount(1, $this->sender->calls);
        [$ids, $payload] = $this->sender->calls[0];
        $this->assertContains($allowed->id, $ids);
        $this->assertNotContains($ordersOnly->id, $ids);
        $this->assertSame('New query from Jane Doe', $payload['title']);
        $this->assertSame('Mailer Box · Qty 500', $payload['body']);
        $this->assertSame(route('dashboard.query.view', $quote->id), $payload['url']);
    }

    public function test_users_without_dashboard_access_are_not_alerted()
    {
        $noDashboard = $this->subscribe($this->userWith(['manage-queries']));
        $allowed = $this->subscribe($this->userWith(['view-dashboard', 'manage-queries']));

        app(AdminAlerts::class)->notify($this->unsavedQuote());

        $this->assertContains($allowed->id, $this->sender->calls[0][0]);
        $this->assertNotContains($noDashboard->id, $this->sender->calls[0][0]);
    }

    public function test_signing_out_turns_alerts_off_for_that_browser_only()
    {
        $user = $this->userWith(['view-dashboard', 'manage-queries']);
        $otherBrowser = $this->subscribe($user);
        $keys = $this->browserKeys();
        $endpoint = 'https://fcm.googleapis.com/fcm/send/shared-pc';

        $this->actingAs($user)
            ->postJson(route('dashboard.push.subscribe'), ['endpoint' => $endpoint, 'keys' => $keys])
            ->assertOk();
        $this->post(route('logout'));

        $this->assertNull(PushSubscription::where('endpoint_hash', PushSubscription::hashEndpoint($endpoint))->first());
        $this->assertNotNull(PushSubscription::find($otherBrowser->id));
    }

    public function test_cart_order_alert_waits_for_the_transaction_and_counts_items()
    {
        $this->subscribe($this->userWith(['view-dashboard', 'manage-orders']));

        \DB::transaction(function () {
            CartOrder::create(['order_number' => 'CBZ-TEST-1', 'name' => 'Sam Lee', 'email' => 's@example.com', 'phone' => '1', 'items_count' => 3, 'total_quantity' => 1500, 'status' => 'pending']);
            $this->assertCount(0, $this->sender->calls);
        });
        $this->app->terminate();

        $this->assertSame('New cart order #CBZ-TEST-1', $this->sender->calls[0][1]['title']);
        $this->assertSame('Sam Lee · 3 items, 1,500 units', $this->sender->calls[0][1]['body']);
    }

    public function test_orders_alert_only_for_product_page_quotes()
    {
        $alerts = app(AdminAlerts::class);

        $this->assertNull($alerts->payloadFor(new VariationQuote(['name' => 'X', 'quantity' => 1, 'referrer_page' => 'something-else'])));
        $this->assertSame('New order from X', $alerts->payloadFor(tap(new VariationQuote(['name' => 'X', 'quantity' => 1, 'referrer_page' => 'variation_quotes']), fn ($q) => $q->id = 9))['title']);
    }

    public function test_order_alert_names_the_product()
    {
        $order = new VariationQuote(['name' => 'X', 'quantity' => 100, 'referrer_page' => 'variation_quotes']);
        $order->id = 9;
        $order->setRelation('product', (new \App\Models\Product())->forceFill(['product_name' => 'Kraft Mailer Box']));

        $this->assertSame('Kraft Mailer Box · Qty 100', app(AdminAlerts::class)->payloadFor($order)['body']);
    }

    public function test_expired_browsers_are_removed_and_delivered_ones_stamped()
    {
        $user = $this->userWith(['view-dashboard', 'manage-queries']);
        $live = $this->subscribe($user);
        $expired = $this->subscribe($user);
        $this->sender->gone = [$expired->id];

        app(AdminAlerts::class)->notify($this->unsavedQuote());

        $this->assertNull(PushSubscription::find($expired->id));
        $this->assertNotNull(PushSubscription::find($live->id)->last_used_at);
    }

    public function test_a_failing_push_service_never_breaks_the_submission()
    {
        $this->subscribe($this->userWith(['view-dashboard', 'manage-queries']));
        $this->sender->throw = true;
        Log::spy();

        app(AdminAlerts::class)->notify($this->unsavedQuote());

        Log::shouldHaveReceived('warning')->withArgs(fn ($m) => str_contains($m, 'Dashboard alert failed: push service down'));
    }

    public function test_real_sender_posts_encrypted_payload_and_reports_gone_endpoints()
    {
        $this->app->forgetInstance(PushSender::class);
        $this->app->bind(PushSender::class, \App\Support\WebPush\WebPushSender::class);
        $keys = WebPushCrypto::createVapidKeys();
        config(['webpush.public_key' => $keys['publicKey'], 'webpush.private_key' => $keys['privateKey'], 'webpush.subject' => 'https://example.test']);

        $user = $this->userWith(['view-dashboard']);
        $ok = $this->subscribe($user, 'https://fcm.googleapis.com/fcm/send/ok');
        $gone = $this->subscribe($user, 'https://fcm.googleapis.com/fcm/send/gone');
        Http::fake([
            'fcm.googleapis.com/fcm/send/ok' => Http::response('', 201),
            'fcm.googleapis.com/fcm/send/gone' => Http::response('', 410),
        ]);

        $this->assertSame(1, app(AdminAlerts::class)->sendTest($user));

        $this->assertNull(PushSubscription::find($gone->id));
        Http::assertSent(fn ($request) => $request->url() === $ok->endpoint
            && $request->hasHeader('Content-Encoding', 'aes128gcm')
            && str_starts_with($request->header('Authorization')[0], 'vapid t=')
            && ! str_contains($request->body(), 'Dashboard alerts are on'));
    }

    public function test_subscribe_endpoint_accepts_real_push_services_only()
    {
        $user = $this->userWith(['view-dashboard']);
        $keys = $this->browserKeys();

        $this->actingAs($user)
            ->postJson(route('dashboard.push.subscribe'), ['endpoint' => 'https://fcm.googleapis.com/fcm/send/abc', 'keys' => $keys])
            ->assertOk();
        $this->assertSame(1, $user->pushSubscriptions()->count());

        foreach (['http://fcm.googleapis.com/x', 'https://evil.example/x', 'https://fcm.googleapis.com.evil.example/x', 'https://169.254.169.254/x'] as $endpoint) {
            $this->actingAs($user)
                ->postJson(route('dashboard.push.subscribe'), ['endpoint' => $endpoint, 'keys' => $keys])
                ->assertStatus(422);
        }

        $this->actingAs($user)
            ->postJson(route('dashboard.push.subscribe'), ['endpoint' => 'https://fcm.googleapis.com/fcm/send/def', 'keys' => ['p256dh' => 'abc', 'auth' => 'def']])
            ->assertStatus(422);

        $this->actingAs($user)
            ->postJson(route('dashboard.push.unsubscribe'), ['endpoint' => 'https://fcm.googleapis.com/fcm/send/abc'])
            ->assertOk();
        $this->assertSame(0, $user->pushSubscriptions()->count());
    }

    private function unsavedQuote(): Quote
    {
        return tap(new Quote(['name' => 'A']), fn ($quote) => $quote->id = 123456);
    }

    private function subscribe(User $user, ?string $endpoint = null): PushSubscription
    {
        $endpoint ??= 'https://fcm.googleapis.com/fcm/send/' . uniqid();
        $keys = $this->browserKeys();

        return PushSubscription::create([
            'user_id' => $user->id,
            'endpoint' => $endpoint,
            'endpoint_hash' => PushSubscription::hashEndpoint($endpoint),
            'public_key' => $keys['p256dh'],
            'auth_token' => $keys['auth'],
        ]);
    }

    private function browserKeys(): array
    {
        return ['p256dh' => WebPushCrypto::createVapidKeys()['publicKey'], 'auth' => WebPushCrypto::b64uEncode(random_bytes(16))];
    }

    private function userWith(array $permissions): User
    {
        $user = User::create(['name' => 'Alert Tester', 'email' => uniqid('alerts', true) . '@example.com', 'password' => 'secret-password']);

        foreach ($permissions as $name) {
            Permission::findOrCreate($name, 'web');
        }
        $user->givePermissionTo($permissions);

        return $user;
    }
}

class FakePushSender implements PushSender
{
    public array $calls = [];
    public array $gone = [];
    public bool $throw = false;

    public function send(iterable $subscriptions, array $payload): array
    {
        if ($this->throw) {
            throw new RuntimeException('push service down');
        }

        $ids = collect($subscriptions)->pluck('id')->all();
        $this->calls[] = [$ids, $payload];

        return ['sent' => array_values(array_diff($ids, $this->gone)), 'gone' => array_values(array_intersect($ids, $this->gone))];
    }
}
