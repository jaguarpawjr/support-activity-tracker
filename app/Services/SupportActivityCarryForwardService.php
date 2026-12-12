<?php

namespace App\Services;

use App\Models\DailyActivity;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class SupportActivityCarryForwardService
{
    public function run(string $date, ?User $actor = null): int
    {
        if ($actor && ! $actor->isAdmin()) {
            abort(403);
        }

        validator(['date' => $date], [
            'date' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
        ])->validate();

        $targetDate = Carbon::parse($date);
        $sourceDate = $targetDate->copy()->subDay()->toDateString();

        return DB::transaction(function () use ($date, $sourceDate): int {
            $pending = DailyActivity::query()
                ->whereDate('activity_date', $sourceDate)
                ->where('status', 'pending')
                ->whereHas('supportActivity', fn ($query) => $query->whereHas(
                    'availabilityPeriods',
                    fn ($periods) => $periods->whereDate('available_from', '<=', $date)
                        ->where(fn ($query) => $query->whereNull('available_until')->orWhereDate('available_until', '>=', $date)),
                ))
                ->get(['support_activity_id', 'responsible_user_id']);

            if ($pending->isEmpty()) {
                return 0;
            }

            $now = now();

            $records = $pending->map(fn (DailyActivity $day): array => [
                'support_activity_id' => $day->support_activity_id,
                'activity_date' => $date,
                'status' => 'pending',
                'responsible_user_id' => $day->responsible_user_id,
                'created_at' => $now,
                'updated_at' => $now,
            ])->all();

            return DB::table('daily_activities')->insertOrIgnore($records);
        });
    }
}
