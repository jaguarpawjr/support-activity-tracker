<?php

namespace App\Services;

use App\Models\DailyActivity;
use App\Models\SupportActivity;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ActivityUpdateService
{
    public function submit(SupportActivity $activity, string $date, User $actor, string $status, string $remark, string $submissionKey): DailyActivity
    {
        validator([
            'date' => $date,
            'status' => $status,
            'remark' => $remark,
            'submission_key' => $submissionKey,
        ], [
            'date' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'status' => ['required', 'in:pending,done'],
            'remark' => ['required', 'string', 'max:2000', 'regex:/\S/u'],
            'submission_key' => ['required', 'uuid'],
        ])->validate();

        return DB::transaction(function () use ($activity, $date, $actor, $status, $remark, $submissionKey): DailyActivity {
            $lockedActivity = SupportActivity::query()->whereKey($activity->id)->lockForUpdate()->firstOrFail();
            abort_unless($lockedActivity->is_active, 404);

            $day = DailyActivity::query()
                ->where('support_activity_id', $lockedActivity->id)
                ->whereDate('activity_date', $date)
                ->first();

            if (! $day) {
                $day = DailyActivity::query()->create([
                    'support_activity_id' => $lockedActivity->id,
                    'activity_date' => $date,
                    'status' => $status,
                    'responsible_user_id' => $lockedActivity->responsible_user_id,
                ]);
            }

            $existing = $day->updates()->where('submission_key', $submissionKey)->first();
            if ($existing) {
                return $day->fresh();
            }

            $day->status = $status;
            $day->save();
            $day->updates()->create([
                'user_id' => $actor->id,
                'actor_name' => $actor->name,
                'status' => $status,
                'remark' => trim($remark),
                'submission_key' => $submissionKey,
            ]);

            return $day->fresh();
        });
    }
}
