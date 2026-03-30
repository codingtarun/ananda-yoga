<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->decimal('amount', 10, 2);
            $table->string('currency', 3)->default('INR');
            $table->string('status')->default('pending'); // pending, paid, failed, refunded, partially_refunded
            $table->string('payment_method')->nullable(); // razorpay, stripe, cash, upi, complimentary
            $table->string('razorpay_order_id')->nullable()->unique();
            $table->string('razorpay_payment_id')->nullable()->unique();
            $table->string('razorpay_signature')->nullable();
            $table->string('invoice_number')->nullable()->unique();
            $table->boolean('gst_applicable')->default(false);
            $table->decimal('gst_amount', 10, 2)->default(0.00);
            $table->string('gst_number')->nullable();     // student's GST number if provided
            $table->text('description')->nullable();
            $table->json('metadata')->nullable();

            // Polymorphic — booking, membership, retreat_booking, workshop_registration, private_session
            $table->nullableMorphs('payable'); // automatically creates payable_type + payable_id composite index

            // Refund
            $table->decimal('refunded_amount', 10, 2)->default(0.00);
            $table->string('refund_reason')->nullable();
            $table->timestamp('refunded_at')->nullable();
            $table->foreignId('refunded_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'status']);
            $table->index(['status', 'paid_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
