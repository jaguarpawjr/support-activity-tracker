<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['support_activity_id', 'activity_date', 'status', 'responsible_user_id'])]
class DailyActivity extends Model
{
    protected function casts(): array
    {
        return ['activity_date' => 'date'];
    }

    /** @return BelongsTo<SupportActivity, $this> */
    public function supportActivity(): BelongsTo
    {
        return $this->belongsTo(SupportActivity::class);
    }

    /** @return BelongsTo<User, $this> */
    public function responsibleUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsible_user_id');
    }

    /** @return HasMany<ActivityUpdate, $this> */
    public function updates(): HasMany
    {
        return $this->hasMany(ActivityUpdate::class)->orderByDesc('created_at')->orderByDesc('id');
    }
}
