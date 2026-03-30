<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('membership_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->string('currency', 3)->default('INR');
            $table->string('billing_cycle'); // monthly, annual, one_time
            $table->unsignedSmallInteger('validity_days')->nullable(); // for class packs
            $table->unsignedSmallInteger('class_credits')->nullable(); // null = unlimited
            $table->boolean('includes_online')->default(false);
            $table->boolean('includes_studio')->default(false);
            $table->boolean('includes_on_demand')->default(false);
            $table->unsignedTinyInteger('includes_private_sessions')->default(0);
            $table->boolean('is_intro_offer')->default(false); // one-time first-time
            $table->boolean('is_featured')->default(false);    // "Most Popular" badge
            $table->boolean('is_best_value')->default(false);  // "Best Value" badge
            $table->json('features')->nullable();               // feature list for pricing page
            $table->string('razorpay_plan_id')->nullable();    // for subscriptions
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['billing_cycle', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('membership_plans');
    }
};
