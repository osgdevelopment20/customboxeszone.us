<?php

namespace App\Support;

use Carbon\Carbon;
use Carbon\CarbonImmutable;

/**
 * A reporting window measured in the business timezone ("today" means today
 * where the team works, not in UTC), with helpers to query UTC timestamps.
 *
 * Built from the dashboard's query string: ?range=today|yesterday|7d|custom
 * plus from/to (Y-m-d) for a custom range. Anything unreadable falls back to
 * today rather than erroring.
 */
final class ReportRange
{
    public const KEYS = ['today', 'yesterday', '7d', 'custom'];

    private function __construct(
        public readonly string $key,
        public readonly CarbonImmutable $start,
        public readonly CarbonImmutable $end,
        private readonly CarbonImmutable $asOf,
    ) {
    }

    public static function timezone(): string
    {
        return config('app.business_timezone') ?: 'UTC';
    }

    public static function fromRequest(array $query, ?CarbonImmutable $now = null): self
    {
        $now = ($now ?? CarbonImmutable::now())->setTimezone(self::timezone());
        $today = $now->startOfDay();

        switch ($query['range'] ?? 'today') {
            case 'yesterday':
                return self::days('yesterday', $today->subDay(), $today->subDay(), $now);
            case '7d':
                return self::days('7d', $today->subDays(6), $today, $now);
            case 'custom':
                $from = self::parseDate($query['from'] ?? null);
                $to = self::parseDate($query['to'] ?? null);

                if ($from && $to && $from->lte($to)) {
                    return self::days('custom', $from, $to, $now);
                }
                break;
        }

        return self::days('today', $today, $today, $now);
    }

    /**
     * Read only the from/to dates (the lists' filter); null when absent or invalid.
     */
    public static function fromDates(mixed $from, mixed $to): ?self
    {
        $range = self::fromRequest(['range' => 'custom', 'from' => $from, 'to' => $to]);

        return $range->key === 'custom' ? $range : null;
    }

    /**
     * The window of equal length immediately before this one. When this one
     * is still running (it includes today), the previous one is cut at the
     * same time of day, so "today so far" compares with "yesterday by now".
     */
    public function previous(): self
    {
        $days = $this->dayCount();
        $previous = self::days('custom', $this->start->subDays($days), $this->start->subDay(), $this->asOf);

        if ($this->isRunning()) {
            return new self('custom', $previous->start, $this->asOf->subDays($days), $this->asOf);
        }

        return $previous;
    }

    /**
     * True while the window includes the present moment.
     */
    public function isRunning(): bool
    {
        return $this->asOf->between($this->start, $this->end);
    }

    public function dayCount(): int
    {
        return $this->start->diffInDays($this->end->startOfDay()) + 1;
    }

    /**
     * Inclusive bounds converted to the app (UTC) timezone, for whereBetween.
     *
     * @return array{0: Carbon, 1: Carbon}
     */
    public function utcBounds(): array
    {
        $appTz = config('app.timezone');

        return [
            Carbon::instance($this->start)->setTimezone($appTz),
            Carbon::instance($this->end)->setTimezone($appTz),
        ];
    }

    public function label(): string
    {
        switch ($this->key) {
            case 'today':
                return 'Today';
            case 'yesterday':
                return 'Yesterday';
            case '7d':
                return 'Last 7 days';
        }

        if ($this->dayCount() === 1) {
            return $this->start->format('M j, Y');
        }

        $sameYear = $this->start->year === $this->end->year;

        return $this->start->format($sameYear ? 'M j' : 'M j, Y') . ' – ' . $this->end->format('M j, Y');
    }

    /**
     * Query string that narrows a dashboard list to this window.
     */
    public function listQuery(): array
    {
        return ['from' => $this->start->toDateString(), 'to' => $this->end->toDateString()];
    }

    private static function days(string $key, CarbonImmutable $start, CarbonImmutable $end, CarbonImmutable $asOf): self
    {
        return new self($key, $start->startOfDay(), $end->endOfDay(), $asOf);
    }

    private static function parseDate($value): ?CarbonImmutable
    {
        if (! is_string($value) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return null;
        }

        $date = CarbonImmutable::createFromFormat('!Y-m-d', $value, self::timezone());

        // createFromFormat rolls 2026-02-31 over into March; reject that.
        return $date && $date->toDateString() === $value ? $date : null;
    }
}
