<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Services\AvailabilityPeriodService;

#[Fillable(['name', 'description', 'is_active', 'created_by', 'responsible_user_id'])]
class SupportActivity extends Model
{
    protected static function booted(): void
    {
        static::created(function (self $activity): void {
            if ($activity->is_active) {
                app(AvailabilityPeriodService::class)->startActivity($activity);
            }
        });
    }

    /** @return BelongsTo<User, $this> */
    public function responsibleUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsible_user_id');
    }

    /** @return HasMany<DailyActivity, $this> */
    public function dailyActivities(): HasMany
    {
        return $this->hasMany(DailyActivity::class);
    }

    /** @return HasMany<SupportActivityAvailabilityPeriod, $this> */
    public function availabilityPeriods(): HasMany
    {
        return $this->hasMany(SupportActivityAvailabilityPeriod::class);
    }
}
