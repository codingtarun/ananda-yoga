<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('retreats', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->text('itinerary')->nullable();          // day by day
            $table->json('daily_schedule')->nullable();     // structured itinerary [{day:1, activities:[...]}]
            $table->json('whats_included')->nullable();     // ['accommodation', 'meals', ...]
            $table->json('whats_not_included')->nullable(); // ['travel', 'personal expenses']
            $table->string('location');
            $table->string('venue_name')->nullable();
            $table->text('location_description')->nullable();
            $table->decimal('map_lat', 10, 8)->nullable();
            $table->decimal('map_lng', 11, 8)->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->foreignId('instructor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->json('pricing_tiers')->nullable();      // [{name:'Shared',price:50000},{name:'Private',price:80000}]
            $table->unsignedSmallInteger('capacity')->default(20);
            $table->unsignedSmallInteger('spots_remaining');
            $table->decimal('deposit_percentage', 5, 2)->default(50.00);
            $table->date('early_bird_deadline')->nullable();
            $table->decimal('early_bird_discount_percentage', 5, 2)->nullable();
            $table->json('images')->nullable();             // array of image paths
            $table->string('hero_image')->nullable();
            $table->text('cancellation_policy')->nullable();
            $table->string('status')->default('upcoming'); // upcoming, ongoing, completed, cancelled
            $table->boolean('is_published')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'is_published']);
            $table->index(['start_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retreats');
    }
};
