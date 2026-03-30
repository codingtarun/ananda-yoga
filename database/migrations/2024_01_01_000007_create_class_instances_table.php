<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_instances', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('class_schedule_id')->constrained()->cascadeOnDelete();
            $table->foreignId('instructor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedSmallInteger('capacity');
            $table->unsignedSmallInteger('spots_remaining');
            $table->string('status')->default('scheduled'); // scheduled, in_progress, completed, cancelled
            $table->string('zoom_link')->nullable();
            $table->string('meeting_id')->nullable();
            $table->string('recording_url')->nullable();
            $table->boolean('has_recording')->default(false);
            $table->boolean('recording_available')->default(false); // visible to students
            $table->timestamp('recording_expires_at')->nullable();  // 7 days after class
            $table->string('cancellation_reason')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->text('instructor_notes')->nullable();
            $table->timestamps();

            $table->index(['date', 'status']);
            $table->index(['instructor_id', 'date']);
            $table->index(['class_schedule_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_instances');
    }
};
