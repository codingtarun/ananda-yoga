<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('class_instance_id')->constrained()->cascadeOnDelete();
            $table->foreignId('membership_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status')->default('confirmed'); // confirmed, waitlisted, cancelled, no_show, completed
            $table->string('payment_method')->nullable();   // membership, class_pack, drop_in, free
            $table->decimal('amount_paid', 10, 2)->default(0.00);
            $table->boolean('reminder_sent')->default(false);
            $table->timestamp('reminder_sent_at')->nullable();
            $table->boolean('attended')->default(false);
            $table->timestamp('checked_in_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->boolean('is_late_cancel')->default(false); // cancelled within 4 hours
            $table->unsignedSmallInteger('waitlist_position')->nullable();
            $table->timestamp('waitlist_notified_at')->nullable();
            $table->timestamp('waitlist_expires_at')->nullable(); // 2 hours to confirm
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['user_id', 'class_instance_id']); // prevent double booking
            $table->index(['user_id', 'status']);
            $table->index(['class_instance_id', 'status']);
            $table->index(['status', 'waitlist_position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
