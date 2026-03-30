<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('videos', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->foreignId('video_category_id')->constrained()->restrictOnDelete();
            $table->foreignId('instructor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('style');        // hatha, vinyasa, yin, meditation, pranayama, etc.
            $table->string('level');        // beginner, intermediate, advanced, all_levels
            $table->unsignedSmallInteger('duration_minutes');
            $table->string('focus_area')->nullable(); // back_pain, flexibility, stress_relief, core, balance
            $table->json('props_needed')->nullable();

            // Video hosting
            $table->string('video_provider')->default('vimeo'); // vimeo, mux, youtube
            $table->string('video_id')->nullable();             // Vimeo/Mux video ID
            $table->string('video_url')->nullable();            // Direct URL
            $table->string('thumbnail_url')->nullable();
            $table->string('preview_url')->nullable();          // Short preview clip

            // Access control
            $table->boolean('is_free')->default(false);         // free preview
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();

            // Engagement
            $table->unsignedInteger('views_count')->default(0);
            $table->unsignedInteger('favorites_count')->default(0);
            $table->decimal('avg_rating', 3, 2)->default(0.00);
            $table->unsignedSmallInteger('ratings_count')->default(0);

            $table->json('tags')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['style', 'level', 'is_published']);
            $table->index(['video_category_id', 'is_published']);
            $table->index(['instructor_id', 'is_published']);
            $table->index(['is_free', 'is_published']);
            $table->index(['views_count']);
            $table->fullText(['title', 'description']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('videos');
    }
};
