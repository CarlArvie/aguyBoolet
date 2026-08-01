<?php

namespace App\Support;

use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class GoalHoursForecast
{
    public function forEntries(iterable $entries, float $targetHours): array
    {
        $targetMinutes = max(0, (int) round($targetHours * 60));
        $rows = $this->normalizeEntries($entries);
        $weekdayRows = $this->weekdayRows($rows);
        $trackedWeekdayCount = $this->trackedWeekdayCount($weekdayRows);
        $totalMinutes = array_sum(array_column($rows, 'minutes'));
        $remainingMinutes = max(0, $targetMinutes - $totalMinutes);

        if ($targetMinutes === 0) {
            return [
                'status' => 'not_available',
                'display_value' => 'No target set',
                'description' => 'Add a target hour value in your profile to estimate your goal date.',
                'remaining_hours' => '0.00',
                'average_hours_per_day' => '0.00',
                'tracked_days' => 0,
            ];
        }

        if ($totalMinutes >= $targetMinutes && !empty($rows)) {
            $goalReachedDate = $this->findGoalReachedDate($rows, $targetMinutes);

            return [
                'status' => 'reached',
                'display_value' => $goalReachedDate?->format('M d, Y') ?? 'Goal reached',
                'description' => 'You have already completed your target hours.',
                'remaining_hours' => '0.00',
                'average_hours_per_day' => $this->formatHours($this->averageMinutesPerWeekday($weekdayRows)),
                'tracked_days' => $trackedWeekdayCount,
            ];
        }

        if (empty($weekdayRows) || $totalMinutes <= 0) {
            return [
                'status' => 'not_available',
                'display_value' => 'Need time entries',
                'description' => 'Add completed weekday entries to estimate when you will reach your target hours.',
                'remaining_hours' => $this->formatHours($remainingMinutes),
                'average_hours_per_day' => '0.00',
                'tracked_days' => 0,
            ];
        }

        $averageMinutesPerWeekday = $this->averageMinutesPerWeekday($weekdayRows);

        if ($averageMinutesPerWeekday <= 0) {
            return [
                'status' => 'not_available',
                'display_value' => 'Need more data',
                'description' => 'The forecast will appear once there is enough weekday time to estimate your pace.',
                'remaining_hours' => $this->formatHours($remainingMinutes),
                'average_hours_per_day' => '0.00',
                'tracked_days' => $trackedWeekdayCount,
            ];
        }

        $lastEntryDate = $rows[array_key_last($rows)]['date'];
        $forecastStart = Carbon::today()->greaterThan($lastEntryDate)
            ? Carbon::today()->subWeekday()
            : $lastEntryDate->copy();
        $estimatedWeekdaysRemaining = (int) ceil($remainingMinutes / $averageMinutesPerWeekday);
        $estimatedGoalDate = $forecastStart->copy()->addWeekdays($estimatedWeekdaysRemaining);

        return [
            'status' => 'forecasted',
            'display_value' => $estimatedGoalDate->format('M d, Y'),
            'description' => sprintf(
                'At your current pace of %s hrs/weekday, you need about %s more weekdays to finish.',
                $this->formatHours($averageMinutesPerWeekday),
                number_format($estimatedWeekdaysRemaining, 0)
            ),
            'remaining_hours' => $this->formatHours($remainingMinutes),
            'average_hours_per_day' => $this->formatHours($averageMinutesPerWeekday),
            'tracked_days' => $trackedWeekdayCount,
        ];
    }

    private function weekdayRows(array $rows): array
    {
        return array_values(array_filter($rows, fn (array $row) => $row['date']->isWeekday()));
    }

    private function normalizeEntries(iterable $entries): array
    {
        $collection = $entries instanceof Collection ? $entries : collect($entries);

        return $collection
            ->filter(function ($entry) {
                return isset($entry->work_date) && $entry->work_date instanceof CarbonInterface;
            })
            ->map(function ($entry) {
                return [
                    'date' => $entry->work_date->copy()->startOfDay(),
                    'minutes' => max(0, (int) ($entry->goal_forecast_minutes ?? 0)),
                ];
            })
            ->filter(fn (array $row) => $row['minutes'] > 0)
            ->sortBy(fn (array $row) => $row['date']->timestamp)
            ->values()
            ->all();
    }

    private function findGoalReachedDate(array $rows, int $targetMinutes): ?CarbonInterface
    {
        $runningMinutes = 0;

        foreach ($rows as $row) {
            $runningMinutes += $row['minutes'];

            if ($runningMinutes >= $targetMinutes) {
                return $row['date']->copy();
            }
        }

        return null;
    }

    private function averageMinutesPerWeekday(array $rows): float
    {
        if (empty($rows)) {
            return 0;
        }

        $firstDate = $rows[0]['date'];
        $lastDate = $rows[array_key_last($rows)]['date'];
        $spanDays = $this->countWeekdaysBetween($firstDate, $lastDate);
        $totalMinutes = array_sum(array_column($rows, 'minutes'));

        return $spanDays > 0 ? $totalMinutes / $spanDays : 0;
    }

    private function trackedWeekdayCount(array $rows): int
    {
        return collect($rows)
            ->pluck('date')
            ->map(fn (CarbonInterface $date) => $date->toDateString())
            ->unique()
            ->count();
    }

    private function countWeekdaysBetween(CarbonInterface $start, CarbonInterface $end): int
    {
        $cursor = $start->copy()->startOfDay();
        $finish = $end->copy()->startOfDay();
        $weekdays = 0;

        while ($cursor->lessThanOrEqualTo($finish)) {
            if ($cursor->isWeekday()) {
                $weekdays += 1;
            }

            $cursor->addDay();
        }

        return $weekdays;
    }

    private function formatHours(float|int $minutes): string
    {
        return number_format(((float) $minutes) / 60, 2, '.', '');
    }
}
