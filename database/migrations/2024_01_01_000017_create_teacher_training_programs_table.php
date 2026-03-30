<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teacher_training_programs', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->text('curriculum')->nullable();
            $table->string('format'); // in_person, online, hybrid
            $table->unsignedSmallInteger('hours');            // 200, 300, etc.
            $table->string('duration_label');                 // "4 weeks", "12 weeks"
            $table->decimal('price_in_person', 10, 2)->nullable();
            $table->decimal('price_online', 10, 2)->nullable();
            $table->json('installment_options')->nullable();  // [{months:3, amount:50000}, ...]
            $table->unsignedSmallInteger('capacity')->default(15);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->foreignId('lead_instructor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->json('accreditations')->nullable();       // ['RYS-200', 'Yoga Alliance']
            $table->string('brochure_pdf')->nullable();
            $table->json('daily_schedule_sample')->nullable();
            $table->json('accommodation_options')->nullable();
            $table->string('hero_image')->nullable();
            $table->json('images')->nullable();
            $table->boolean('is_accepting_applications')->default(false);
            $table->boolean('is_published')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['is_published', 'is_accepting_applications'], 'ytt_published_accepting_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teacher_training_programs');
    }
};
