<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('instructor_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('title')->nullable();             // "RYT-500, E-RYT-200"
            $table->text('bio');
            $table->text('teaching_philosophy')->nullable();
            $table->json('specializations')->nullable();     // ['hatha', 'meditation', 'philosophy']
            $table->json('certifications')->nullable();      // ['RYT-500', 'E-RYT-200', ...]
            $table->unsignedSmallInteger('years_experience')->default(1);
            $table->string('intro_video_url')->nullable();
            $table->string('instagram_handle')->nullable();
            $table->decimal('private_session_rate', 10, 2)->nullable();
            $table->boolean('offers_private_sessions')->default(true);
            $table->json('availability')->nullable();        // available days/times for private sessions
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('instructor_profiles');
    }
};
