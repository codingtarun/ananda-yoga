<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('private_sessions', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('instructor_id')->constrained('users')->cascadeOnDelete();
            $table->date('date');
            $table->time('start_time');
            $table->unsignedSmallInteger('duration_minutes')->default(60);
            $table->string('session_type');  // discovery_call, personal_practice, therapeutic, mentorship
            $table->string('focus')->nullable(); // general, therapeutic, prenatal, meditation
            $table->text('intake_notes')->nullable();
            $table->string('zoom_link')->nullable();
            $table->string('meeting_id')->nullable();
            $table->string('practice_plan_pdf')->nullable();
            $table->text('session_summary')->nullable();
            $table->decimal('amount', 10, 2)->default(0.00);
            $table->string('status')->default('scheduled'); // scheduled, completed, cancelled, no_show
            $table->timestamp('cancelled_at')->nullable();
            $table->string('cancellation_reason')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['student_id', 'date']);
            $table->index(['instructor_id', 'date']);
            $table->index(['date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('private_sessions');
    }
};
