<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('style');        // hatha, vinyasa, yin, restorative, power, meditation, pranayama, kundalini, ashtanga
            $table->string('level');        // beginner, intermediate, advanced, all_levels
            $table->unsignedSmallInteger('duration_minutes')->default(60); // 30, 45, 60, 90
            $table->unsignedSmallInteger('capacity')->default(15);
            $table->decimal('drop_in_price', 10, 2)->default(500.00);
            $table->boolean('is_online')->default(false);
            $table->boolean('is_in_studio')->default(true);
            $table->string('color_code', 7)->default('#7D8B6A'); // For schedule color-coding
            $table->string('image')->nullable();
            $table->json('what_to_bring')->nullable();   // ['mat', 'water bottle', ...]
            $table->json('props_needed')->nullable();    // ['blocks', 'strap', ...]
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['style', 'level']);
            $table->index(['is_active', 'is_online']);
            $table->fullText(['name', 'description']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_types');
    }
};
