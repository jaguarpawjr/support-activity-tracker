<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('support_activities', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('daily_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('support_activity_id')->constrained()->restrictOnDelete();
            $table->date('activity_date');
            $table->string('status', 20);
            $table->timestamps();
            $table->unique(['support_activity_id', 'activity_date']);
            $table->index(['activity_date', 'status']);
        });

        Schema::create('activity_updates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('daily_activity_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('actor_name');
            $table->string('status', 20);
            $table->text('remark');
            $table->timestamp('created_at')->useCurrent();
            $table->index(['daily_activity_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_updates');
        Schema::dropIfExists('daily_activities');
        Schema::dropIfExists('support_activities');
    }
};
