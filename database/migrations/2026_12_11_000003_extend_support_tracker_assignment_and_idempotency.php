<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('support_activities', function (Blueprint $table) {
            $table->foreignId('responsible_user_id')->nullable()->after('created_by')->constrained('users')->nullOnDelete();
            $table->index(['is_active', 'responsible_user_id'], 'support_activities_active_responsible_index');
        });

        Schema::table('daily_activities', function (Blueprint $table) {
            $table->foreignId('responsible_user_id')->nullable()->after('activity_date')->constrained('users')->nullOnDelete();
        });

        Schema::table('activity_updates', function (Blueprint $table) {
            $table->string('submission_key', 80)->nullable()->after('remark');
            $table->unique(['daily_activity_id', 'submission_key'], 'activity_updates_daily_submission_unique');
        });
    }

    public function down(): void
    {
        Schema::table('activity_updates', function (Blueprint $table) {
            $table->dropUnique('activity_updates_daily_submission_unique');
            $table->dropColumn('submission_key');
        });
        Schema::table('daily_activities', function (Blueprint $table) {
            $table->dropConstrainedForeignId('responsible_user_id');
        });
        Schema::table('support_activities', function (Blueprint $table) {
            $table->dropIndex('support_activities_active_responsible_index');
            $table->dropConstrainedForeignId('responsible_user_id');
        });
    }
};
