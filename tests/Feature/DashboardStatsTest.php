<?php

namespace Tests\Feature;

use App\Models\Quote;
use App\Models\User;
use App\Support\DashboardStats;
use App\Support\ReportRange;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Event;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class DashboardStatsTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        config(['app.business_timezone' => 'America/New_York']);
        // Keep these tests from sending alerts.
        Event::fake(['eloquent.created: ' . Quote::class]);
    }

    public function test_counts_only_the_range_and_only_permitted_lists()
    {
        $now = CarbonImmutable::parse('2026-12-19 15:00:00', 'UTC');
        $range = ReportRange::fromRequest(['range' => 'today'], $now);
        $before = Quote::query()->whereBetween('created_at', $range->utcBounds())->count();

        $this->makeQuote('2026-12-19 14:00:00'); // today in New York
        $this->makeQuote('2026-12-19 04:30:00'); // still the 18th in New York

        $user = $this->userWith(['view-dashboard', 'manage-queries']);
        $cards = collect(DashboardStats::for($user, $range))->keyBy('key');

        $this->assertSame(['queries'], $cards->keys()->all());
        $this->assertSame($before + 1, $cards['queries']['count']);
        $this->assertStringContainsString('from=2026-12-19&to=2026-12-19', $cards['queries']['url']);

        $editor = $this->userWith(['view-dashboard']);
        $this->assertSame([], DashboardStats::for($editor, $range));
    }

    public function test_dashboard_home_renders_the_cards()
    {
        $user = $this->userWith(['view-dashboard', 'manage-queries', 'manage-orders']);

        $this->actingAs($user)
            ->get(route('dashboard.home', ['range' => 'yesterday']))
            ->assertOk()
            ->assertSee('Queries')
            ->assertSee('Cart Orders')
            ->assertSee('Yesterday');
    }

    public function test_cards_carry_the_ranges_rows_newest_first()
    {
        $now = CarbonImmutable::parse('2020-03-10 20:00:00', 'UTC');
        $range = ReportRange::fromRequest(['range' => 'today'], $now);
        $older = $this->makeQuote('2020-03-10 13:00:00');
        $newer = $this->makeQuote('2020-03-10 15:00:00');
        $this->makeQuote('2020-03-09 15:00:00'); // previous day: not listed

        $user = $this->userWith(['view-dashboard', 'manage-queries']);
        $rows = collect(DashboardStats::for($user, $range))->firstWhere('key', 'queries')['rows'];

        $this->assertSame([$newer->id, $older->id], $rows->pluck('id')->all());
    }

    public function test_dashboard_home_shows_todays_submissions_in_tabs()
    {
        $quote = $this->makeQuote(now()->toDateTimeString());
        $user = $this->userWith(['view-dashboard', 'manage-queries', 'manage-orders']);

        $this->actingAs($user)
            ->get(route('dashboard.home'))
            ->assertOk()
            ->assertSee('role="tablist"', false)
            ->assertSee('lead@example.com')
            ->assertSee(route('dashboard.query.view', $quote->id));

        $editor = $this->userWith(['view-dashboard']);
        $this->actingAs($editor)
            ->get(route('dashboard.home'))
            ->assertOk()
            ->assertDontSee('role="tablist"', false);
    }

    public function test_list_ajax_is_narrowed_by_the_card_dates()
    {
        $inRange = $this->makeQuote('2020-03-10 15:00:00');
        $this->makeQuote('2020-03-12 15:00:00');
        $user = $this->userWith(['view-dashboard', 'manage-queries']);

        $response = $this->actingAs($user)
            ->getJson(route('dashboard.query.index', ['from' => '2020-03-10', 'to' => '2020-03-10', 'draw' => 1, 'start' => 0, 'length' => 100]), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk();

        $this->assertSame(1, $response->json('recordsFiltered'));
        $this->assertSame($inRange->id, (int) $response->json('data.0.id'));
    }

    private function makeQuote(string $utc): Quote
    {
        $quote = new Quote(['name' => 'Test Lead', 'email' => 'lead@example.com', 'phone' => '1']);
        $quote->created_at = $utc;
        $quote->updated_at = $utc;
        $quote->save();

        return $quote;
    }

    private function userWith(array $permissions): User
    {
        $user = User::create([
            'name' => 'Stats Tester',
            'email' => uniqid('stats', true) . '@example.com',
            'password' => 'secret-password',
        ]);

        foreach ($permissions as $name) {
            Permission::findOrCreate($name, 'web');
        }
        $user->givePermissionTo($permissions);

        return $user;
    }
}
