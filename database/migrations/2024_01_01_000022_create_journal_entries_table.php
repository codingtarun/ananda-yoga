<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('journal_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('booking_id')->nullable()->constrained()->nullOnDelete();
            $table->date('date');
            $table->string('mood')->nullable();           // happy, calm, energized, tired, stressed, peaceful
            $table->unsignedTinyInteger('energy_level')->nullable(); // 1-10
            $table->unsignedTinyInteger('body_awareness')->nullable(); // 1-10
            $table->text('notes')->nullable();
            $table->string('class_name')->nullable();     // auto-filled from booking
            $table->json('intentions')->nullable();       // ['focus on breath', 'hip openers']
            $table->json('highlights')->nullable();       // ['held crow pose for 5 breaths']
            $table->timestamps();

            $table->index(['user_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('journal_entries');
    }
};
