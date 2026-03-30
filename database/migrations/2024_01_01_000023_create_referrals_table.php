<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('referrals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('referrer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('referred_id')->constrained('users')->cascadeOnDelete();
            $table->string('reward_type')->default('free_class'); // free_class, discount
            $table->string('reward_status')->default('pending'); // pending, credited, expired
            $table->decimal('reward_value', 10, 2)->nullable();  // discount amount
            $table->timestamp('credited_at')->nullable();
            $table->timestamps();

            $table->unique(['referrer_id', 'referred_id']);
            $table->index(['referrer_id', 'reward_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('referrals');
    }
};
