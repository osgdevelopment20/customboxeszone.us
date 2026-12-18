<?php

namespace Tests\Unit;

use App\Support\ReportRange;
use Carbon\CarbonImmutable;
use Tests\TestCase;

class ReportRangeTest extends TestCase
{
    private CarbonImmutable $now;

    protected function setUp(): void
    {
        parent::setUp();
        config(['app.business_timezone' => 'America/New_York']);
        // 03:00 UTC on the 19th is still the evening of the 18th in New York.
        $this->now = CarbonImmutable::parse('2026-12-19 03:00:00', 'UTC');
    }

    public function test_today_is_measured_in_the_business_timezone()
    {
        $range = ReportRange::fromRequest([], $this->now);

        $this->assertSame('today', $range->key);
        $this->assertSame('2026-12-18', $range->start->toDateString());
        [$from, $to] = $range->utcBounds();
        $this->assertSame('2026-12-18 05:00:00', $from->format('Y-m-d H:i:s'));
        $this->assertSame('2026-12-19 04:59:59', $to->format('Y-m-d H:i:s'));
    }

    public function test_yesterday_and_last_seven_days()
    {
        $yesterday = ReportRange::fromRequest(['range' => 'yesterday'], $this->now);
        $this->assertSame(['from' => '2026-12-17', 'to' => '2026-12-17'], $yesterday->listQuery());

        $week = ReportRange::fromRequest(['range' => '7d'], $this->now);
        $this->assertSame(['from' => '2026-12-12', 'to' => '2026-12-18'], $week->listQuery());
        $this->assertSame(7, $week->dayCount());
    }

    public function test_custom_range()
    {
        $range = ReportRange::fromRequest(['range' => 'custom', 'from' => '2026-11-01', 'to' => '2026-11-30'], $this->now);

        $this->assertSame('custom', $range->key);
        $this->assertSame(30, $range->dayCount());
        $this->assertSame('Nov 1 – Nov 30, 2026', $range->label());
    }

    /**
     * @dataProvider badCustomRanges
     */
    public function test_unreadable_custom_range_falls_back_to_today(array $query)
    {
        $range = ReportRange::fromRequest(['range' => 'custom'] + $query, $this->now);

        $this->assertSame('today', $range->key);
        $this->assertNull(ReportRange::fromDates($query['from'] ?? null, $query['to'] ?? null));
    }

    public function badCustomRanges(): array
    {
        return [
            'from after to' => [['from' => '2026-12-10', 'to' => '2026-12-01']],
            'garbage' => [['from' => 'yesterday', 'to' => '<script>']],
            'impossible date' => [['from' => '2026-02-31', 'to' => '2026-03-02']],
            'missing to' => [['from' => '2026-12-01']],
            'array input' => [['from' => ['x'], 'to' => '2026-12-01']],
        ];
    }

    public function test_unknown_range_key_falls_back_to_today()
    {
        $this->assertSame('today', ReportRange::fromRequest(['range' => 'decade'], $this->now)->key);
    }

    public function test_previous_of_a_finished_range_is_the_full_period_before()
    {
        $previous = ReportRange::fromRequest(['range' => 'yesterday'], $this->now)->previous();
        $this->assertSame(['from' => '2026-12-16', 'to' => '2026-12-16'], $previous->listQuery());
        $this->assertSame('2026-12-16 23:59:59', $previous->end->format('Y-m-d H:i:s'));

        $custom = ReportRange::fromRequest(['range' => 'custom', 'from' => '2026-11-01', 'to' => '2026-11-30'], $this->now)->previous();
        $this->assertSame(['from' => '2026-10-02', 'to' => '2026-10-31'], $custom->listQuery());
    }

    public function test_previous_of_a_running_range_stops_at_the_same_time_of_day()
    {
        // $this->now is 22:00 on Dec 18 in New York.
        $today = ReportRange::fromRequest([], $this->now);
        $this->assertTrue($today->isRunning());
        $previousDay = $today->previous();
        $this->assertSame('2026-12-17 00:00:00', $previousDay->start->format('Y-m-d H:i:s'));
        $this->assertSame('2026-12-17 22:00:00', $previousDay->end->format('Y-m-d H:i:s'));

        $previousWeek = ReportRange::fromRequest(['range' => '7d'], $this->now)->previous();
        $this->assertSame('2026-12-05 00:00:00', $previousWeek->start->format('Y-m-d H:i:s'));
        $this->assertSame('2026-12-11 22:00:00', $previousWeek->end->format('Y-m-d H:i:s'));
    }
}
