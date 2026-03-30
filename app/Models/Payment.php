<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Payment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid', 'user_id', 'amount', 'currency', 'status',
        'payment_method', 'razorpay_order_id', 'razorpay_payment_id',
        'razorpay_signature', 'invoice_number', 'gst_applicable',
        'gst_amount', 'gst_number', 'description', 'metadata',
        'payable_type', 'payable_id', 'refunded_amount', 'refund_reason',
        'refunded_at', 'refunded_by', 'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'status'          => PaymentStatus::class,
            'amount'          => 'decimal:2',
            'gst_amount'      => 'decimal:2',
            'refunded_amount' => 'decimal:2',
            'gst_applicable'  => 'boolean',
            'metadata'        => 'array',
            'paid_at'         => 'datetime',
            'refunded_at'     => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Payment $payment): void {
            $payment->uuid ??= (string) Str::uuid();
            if (! $payment->invoice_number) {
                $payment->invoice_number = 'AY-' . date('Y') . '-' . str_pad(
                    (string) (static::whereYear('created_at', date('Y'))->count() + 1),
                    5, '0', STR_PAD_LEFT
                );
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function payable(): MorphTo
    {
        return $this->morphTo();
    }

    public function refundedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'refunded_by');
    }

    public function scopePaid($query)
    {
        return $query->where('status', PaymentStatus::Paid->value);
    }

    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function getNetAmountAttribute(): float
    {
        return (float) $this->amount - (float) $this->refunded_amount;
    }
}
