<?php

namespace App\Support;

use App\Models\User;

/**
 * Submission counts for the dashboard home, limited to the lists the user
 * is allowed to open.
 */
final class DashboardStats
{
    // Rows shown per tab on the dashboard; the card links to the full list.
    public const ROW_LIMIT = 50;

    /**
     * @return array<int, array{key: string, label: string, icon: string, count: int, previous: int, url: string, rows: \Illuminate\Support\Collection}>
     */
    public static function for(User $user, ReportRange $range): array
    {
        $previous = $range->previous();
        $cards = [];

        foreach (SubmissionTypes::all() as $key => $type) {
            if (! $user->can($type['permission'])) {
                continue;
            }

            $cards[] = [
                'key' => $key,
                'label' => $type['label'],
                'icon' => $type['icon'],
                'count' => self::count($type, $range),
                'previous' => self::count($type, $previous),
                'url' => route($type['list_route'], $range->listQuery()),
                'rows' => self::rows($type, $range),
            ];
        }

        return $cards;
    }

    private static function count(array $type, ReportRange $range): int
    {
        return self::query($type, $range)->count();
    }

    private static function rows(array $type, ReportRange $range)
    {
        return self::query($type, $range)
            ->with($type['with'] ?? [])
            ->latest()
            ->orderByDesc('id')
            ->limit(self::ROW_LIMIT)
            ->get();
    }

    private static function query(array $type, ReportRange $range)
    {
        return $type['model']::query()
            ->where($type['where'] ?? [])
            ->whereBetween('created_at', $range->utcBounds());
    }
}
