<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('workshops', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->text('what_you_will_learn')->nullable();
            $table->text('who_its_for')->nullable();
            $table->foreignId('instructor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedSmallInteger('duration_minutes');
            $table->decimal('price', 10, 2);
            $table->unsignedSmallInteger('capacity')->default(20);
            $table->unsignedSmallInteger('spots_remaining');
            $table->boolean('is_online')->default(false);
            $table->boolean('is_in_studio')->default(true);
            $table->string('zoom_link')->nullable();
            $table->string('meeting_id')->nullable();
            $table->string('recording_url')->nullable();
            $table->string('hero_image')->nullable();
            $table->string('status')->default('upcoming'); // upcoming, completed, cancelled
            $table->boolean('is_published')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['date', 'status', 'is_published']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workshops');
    }
};
