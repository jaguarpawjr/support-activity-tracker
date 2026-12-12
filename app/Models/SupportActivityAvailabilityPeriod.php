<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['support_activity_id', 'available_from', 'available_until', 'source'])]
class SupportActivityAvailabilityPeriod extends Model
{
    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'available_from' => 'date',
            'available_until' => 'date',
        ];
    }

    /** @return BelongsTo<SupportActivity, $this> */
    public function supportActivity(): BelongsTo
    {
        return $this->belongsTo(SupportActivity::class);
    }
}
