<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

#[Fillable(['daily_activity_id', 'user_id', 'actor_name', 'status', 'remark', 'submission_key'])]
class ActivityUpdate extends Model
{
    public const UPDATED_AT = null;

    protected static function booted(): void
    {
        static::updating(fn () => throw new LogicException('Activity updates are immutable.'));
        static::deleting(fn () => throw new LogicException('Activity updates are immutable.'));
    }

    /** @return BelongsTo<DailyActivity, $this> */
    public function dailyActivity(): BelongsTo
    {
        return $this->belongsTo(DailyActivity::class);
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
