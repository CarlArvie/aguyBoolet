<?php

namespace Tests\Unit;

use App\Support\GoalHoursForecast;
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

class GoalHoursForecastTest extends TestCase
{
    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_it_forecasts_a_goal_date_from_recorded_pace(): void
    {
        Carbon::setTestNow('2026-04-08');

        $forecast = (new GoalHoursForecast())->forEntries([
            (object) [
                'work_date' => Carbon::parse('2026-04-01'),
                'goal_forecast_minutes' => 480,
            ],
            (object) [
                'work_date' => Carbon::parse('2026-04-02'),
                'goal_forecast_minutes' => 360,
            ],
        ], 30.0);

        $this->assertSame('forecasted', $forecast['status']);
        $this->assertSame('Apr 10, 2026', $forecast['display_value']);
        $this->assertSame('16.00', $forecast['remaining_hours']);
        $this->assertSame('7.00', $forecast['average_hours_per_day']);
        $this->assertSame(2, $forecast['tracked_days']);
    }

    public function test_it_counts_unique_weekdays_when_multiple_entries_share_a_date(): void
    {
        Carbon::setTestNow('2026-04-08');

        $forecast = (new GoalHoursForecast())->forEntries([
            (object) [
                'work_date' => Carbon::parse('2026-04-07'),
                'goal_forecast_minutes' => 240,
            ],
            (object) [
                'work_date' => Carbon::parse('2026-04-07'),
                'goal_forecast_minutes' => 120,
            ],
            (object) [
                'work_date' => Carbon::parse('2026-04-08'),
                'goal_forecast_minutes' => 180,
            ],
        ], 20.0);

        $this->assertSame(2, $forecast['tracked_days']);
    }

    public function test_it_can_finish_today_when_one_weekday_remains_and_today_has_no_entry(): void
    {
        Carbon::setTestNow('2026-04-08');

        $forecast = (new GoalHoursForecast())->forEntries([
            (object) [
                'work_date' => Carbon::parse('2026-04-07'),
                'goal_forecast_minutes' => 480,
            ],
        ], 16.0);

        $this->assertSame('forecasted', $forecast['status']);
        $this->assertSame('Apr 08, 2026', $forecast['display_value']);
    }

    public function test_it_returns_the_date_the_goal_was_reached(): void
    {
        Carbon::setTestNow('2026-04-08');

        $forecast = (new GoalHoursForecast())->forEntries([
            (object) [
                'work_date' => Carbon::parse('2026-04-01'),
                'goal_forecast_minutes' => 480,
            ],
            (object) [
                'work_date' => Carbon::parse('2026-04-03'),
                'goal_forecast_minutes' => 480,
            ],
            (object) [
                'work_date' => Carbon::parse('2026-04-05'),
                'goal_forecast_minutes' => 240,
            ],
        ], 18.0);

        $this->assertSame('reached', $forecast['status']);
        $this->assertSame('Apr 05, 2026', $forecast['display_value']);
        $this->assertSame('0.00', $forecast['remaining_hours']);
    }

    public function test_it_requires_completed_entries_before_showing_a_forecast(): void
    {
        $forecast = (new GoalHoursForecast())->forEntries([], 40.0);

        $this->assertSame('not_available', $forecast['status']);
        $this->assertSame('Need time entries', $forecast['display_value']);
        $this->assertSame('40.00', $forecast['remaining_hours']);
        $this->assertSame(0, $forecast['tracked_days']);
    }
}
