<?php

namespace App\Services;

use App\Models\DailyActivity;
use App\Models\PersonnelAvailabilityPeriod;
use App\Models\SupportActivity;
use App\Models\SupportActivityAvailabilityPeriod;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class AvailabilityPeriodService
{
    public function startActivity(SupportActivity $activity, ?string $date = null, string $source = 'tracked'): void
    {
        $date ??= today()->toDateString();

        DB::transaction(function () use ($activity, $date, $source): void {
            $lockedActivity = SupportActivity::query()->lockForUpdate()->findOrFail($activity->id);

            if (SupportActivityAvailabilityPeriod::query()->where('support_activity_id', $lockedActivity->id)->whereNull('available_until')->exists()) {
                return;
            }

            SupportActivityAvailabilityPeriod::query()->create([
                'support_activity_id' => $lockedActivity->id,
                'available_from' => $date,
                'source' => $source,
            ]);
        });
    }

    public function setActivityAvailable(SupportActivity $activity, bool $available): void
    {
        DB::transaction(function () use ($activity, $available): void {
            $lockedActivity = SupportActivity::query()->lockForUpdate()->findOrFail($activity->id);

            if ((bool) $lockedActivity->is_active === $available) {
                return;
            }

            if ($available) {
                $this->openActivityPeriod($lockedActivity, today()->toDateString(), 'tracked');
            } else {
                $this->closeActivityPeriod($lockedActivity, today()->toDateString());
            }

            $lockedActivity->update(['is_active' => $available]);
        });
    }

    public function startPersonnel(User $user, ?string $date = null, string $source = 'tracked'): void
    {
        $date ??= today()->toDateString();

        DB::transaction(function () use ($user, $date, $source): void {
            $lockedUser = User::query()->lockForUpdate()->findOrFail($user->id);

            if (PersonnelAvailabilityPeriod::query()->where('user_id', $lockedUser->id)->whereNull('available_until')->exists()) {
                return;
            }

            PersonnelAvailabilityPeriod::query()->create([
                'user_id' => $lockedUser->id,
                'available_from' => $date,
                'source' => $source,
            ]);
        });
    }

    public function endPersonnel(User $user, ?string $date = null): void
    {
        DB::transaction(function () use ($user, $date): void {
            $lockedUser = User::query()->lockForUpdate()->findOrFail($user->id);
            $period = PersonnelAvailabilityPeriod::query()
                ->where('user_id', $lockedUser->id)
                ->whereNull('available_until')
                ->lockForUpdate()
                ->first();

            if (! $period) {
                return;
            }

            $lastAvailableDate = Carbon::parse($date ?? today()->toDateString())->subDay()->toDateString();

            if ($period->available_from->toDateString() > $lastAvailableDate) {
                $period->delete();

                return;
            }

            $period->update(['available_until' => $lastAvailableDate]);
        });
    }

    private function openActivityPeriod(SupportActivity $activity, string $date, string $source): void
    {
        if (SupportActivityAvailabilityPeriod::query()->where('support_activity_id', $activity->id)->whereNull('available_until')->exists()) {
            return;
        }

        SupportActivityAvailabilityPeriod::query()->create([
            'support_activity_id' => $activity->id,
            'available_from' => $date,
            'source' => $source,
        ]);
    }

    private function closeActivityPeriod(SupportActivity $activity, string $date): void
    {
        $period = SupportActivityAvailabilityPeriod::query()
            ->where('support_activity_id', $activity->id)
            ->whereNull('available_until')
            ->lockForUpdate()
            ->first();

        if (! $period) {
            return;
        }

        $lastAvailableDate = Carbon::parse($date)->subDay()->toDateString();

        if ($period->available_from->toDateString() > $lastAvailableDate) {
            $period->delete();

            return;
        }

        $period->update(['available_until' => $lastAvailableDate]);
    }
}
