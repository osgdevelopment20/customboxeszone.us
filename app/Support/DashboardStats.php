<?php

namespace App\Support;

use App\Models\User;

/**
 * Submission counts for the dashboard home, limited to the lists the user
 * is allowed to open.
 */
final class DashboardStats
{
    /**
     * @return array<int, array{key: string, label: string, icon: string, count: int, previous: int, url: string}>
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
            ];
        }

        return $cards;
    }

    private static function count(array $type, ReportRange $range): int
    {
        return $type['model']::query()
            ->where($type['where'] ?? [])
            ->whereBetween('created_at', $range->utcBounds())
            ->count();
    }
}
