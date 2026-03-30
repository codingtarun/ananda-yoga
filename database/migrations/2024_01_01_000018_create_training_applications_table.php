<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_applications', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_training_program_id')->constrained()->cascadeOnDelete();
            $table->text('yoga_experience');
            $table->text('motivation');
            $table->text('teaching_goals');
            $table->string('current_practice_frequency')->nullable();
            $table->boolean('has_completed_200hr')->default(false);
            $table->text('health_considerations')->nullable();
            $table->string('preferred_format')->nullable(); // in_person, online
            $table->string('status')->default('submitted'); // submitted, under_review, accepted, rejected, enrolled
            $table->text('admin_notes')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->index(['teacher_training_program_id', 'status']);
            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_applications');
    }
};
