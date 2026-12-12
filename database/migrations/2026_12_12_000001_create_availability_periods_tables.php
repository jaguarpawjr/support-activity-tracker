<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('support_activity_availability_periods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('support_activity_id');

            $table->foreign('support_activity_id', 'sap_activity_fk')
                ->references('id')
                ->on('support_activities')
                ->cascadeOnDelete();
            $table->date('available_from');
            $table->date('available_until')->nullable();
            $table->string('source', 40);
            $table->unique(['support_activity_id', 'available_from'], 'activity_availability_start_unique');
            $table->index(['support_activity_id', 'available_from', 'available_until'], 'activity_availability_period_index');
        });

        Schema::create('personnel_availability_periods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable();

            $table->foreign('user_id', 'pap_user_fk')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
            $table->date('available_from');
            $table->date('available_until')->nullable();
            $table->string('source', 40);
            $table->unique(['user_id', 'available_from'], 'personnel_availability_start_unique');
            $table->index(['user_id', 'available_from', 'available_until'], 'personnel_availability_period_index');
        });

        $cutoff = today()->toDateString();

        $historicalActivityDays = DB::table('daily_activities')
            ->join('support_activities', 'support_activities.id', '=', 'daily_activities.support_activity_id')
            ->select('daily_activities.support_activity_id', 'daily_activities.activity_date')
            ->distinct()
            ->where(function ($query) use ($cutoff): void {
                $query->whereDate('daily_activities.activity_date', '<', $cutoff)
                    ->orWhere(fn ($query) => $query->whereDate('daily_activities.activity_date', '=', $cutoff)
                        ->where('support_activities.is_active', false));
            })
            ->get();

        foreach ($historicalActivityDays as $day) {
            DB::table('support_activity_availability_periods')->insert([
                'support_activity_id' => $day->support_activity_id,
                'available_from' => $day->activity_date,
                'available_until' => $day->activity_date,
                'source' => 'recorded_daily_activity',
            ]);
        }

        DB::table('support_activities')->where('is_active', true)->orderBy('id')->eachById(function ($activity) use ($cutoff): void {
            DB::table('support_activity_availability_periods')->insert([
                'support_activity_id' => $activity->id,
                'available_from' => $cutoff,
                'available_until' => null,
                'source' => 'migration_cutoff',
            ]);
        });

        $historicalPersonnelDays = DB::table('activity_updates')
            ->join('daily_activities', 'daily_activities.id', '=', 'activity_updates.daily_activity_id')
            ->whereNotNull('activity_updates.user_id')
            ->whereDate('daily_activities.activity_date', '<', $cutoff)
            ->select('activity_updates.user_id', 'daily_activities.activity_date')
            ->distinct()
            ->get();

        foreach ($historicalPersonnelDays as $day) {
            DB::table('personnel_availability_periods')->insert([
                'user_id' => $day->user_id,
                'available_from' => $day->activity_date,
                'available_until' => $day->activity_date,
                'source' => 'recorded_update',
            ]);
        }

        DB::table('users')->orderBy('id')->eachById(function ($user) use ($cutoff): void {
            DB::table('personnel_availability_periods')->insert([
                'user_id' => $user->id,
                'available_from' => $cutoff,
                'available_until' => null,
                'source' => 'migration_cutoff',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personnel_availability_periods');
        Schema::dropIfExists('support_activity_availability_periods');
    }
};
