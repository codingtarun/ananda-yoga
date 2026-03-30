<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('waitlist_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('class_instance_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('position');
            $table->string('status')->default('waiting'); // waiting, notified, confirmed, expired, removed
            $table->timestamp('notified_at')->nullable();
            $table->timestamp('expires_at')->nullable(); // 2 hours after notification
            $table->timestamps();

            $table->unique(['user_id', 'class_instance_id']);
            $table->index(['class_instance_id', 'status', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('waitlist_entries');
    }
};
