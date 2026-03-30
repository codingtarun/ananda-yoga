<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('memberships', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('membership_plan_id')->constrained()->restrictOnDelete();
            $table->string('status')->default('active'); // active, paused, expired, cancelled
            $table->date('starts_at');
            $table->date('expires_at')->nullable();
            $table->date('renews_at')->nullable();
            $table->unsignedSmallInteger('credits_remaining')->nullable(); // null = unlimited
            $table->unsignedSmallInteger('credits_used')->default(0);
            $table->boolean('auto_renew')->default(true);
            $table->string('razorpay_subscription_id')->nullable();
            $table->string('razorpay_plan_id')->nullable();
            $table->timestamp('paused_at')->nullable();
            $table->date('pause_until')->nullable();
            $table->unsignedTinyInteger('pause_count')->default(0); // max 1 per year
            $table->timestamp('cancelled_at')->nullable();
            $table->string('cancellation_reason')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'status']);
            $table->index(['status', 'expires_at']);
            $table->index(['status', 'renews_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('memberships');
    }
};
