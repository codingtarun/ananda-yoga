<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\BookingStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Booking extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid', 'user_id', 'class_instance_id', 'membership_id',
        'status', 'payment_method', 'amount_paid', 'reminder_sent',
        'reminder_sent_at', 'attended', 'checked_in_at',
        'cancelled_at', 'cancellation_reason', 'is_late_cancel',
        'waitlist_position', 'waitlist_notified_at', 'waitlist_expires_at',
    ];

    protected function casts(): array
    {
        return [
            'status'               => BookingStatus::class,
            'amount_paid'          => 'decimal:2',
            'reminder_sent'        => 'boolean',
            'reminder_sent_at'     => 'datetime',
            'attended'             => 'boolean',
            'checked_in_at'        => 'datetime',
            'cancelled_at'         => 'datetime',
            'is_late_cancel'       => 'boolean',
            'waitlist_notified_at' => 'datetime',
            'waitlist_expires_at'  => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Booking $booking): void {
            $booking->uuid ??= (string) Str::uuid();
        });
    }

    // ─── Relationships ─────────────────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function classInstance(): BelongsTo
    {
        return $this->belongsTo(ClassInstance::class);
    }

    public function membership(): BelongsTo
    {
        return $this->belongsTo(Membership::class);
    }

    public function payment(): HasOne
    {
        return $this->morphOne(Payment::class, 'payable');
    }

    public function journalEntry(): HasOne
    {
        return $this->hasOne(JournalEntry::class);
    }

    // ─── Scopes ────────────────────────────────────────────────────────────

    public function scopeConfirmed($query)
    {
        return $query->where('status', BookingStatus::Confirmed->value);
    }

    public function scopeUpcoming($query)
    {
        return $query->whereHas('classInstance', fn ($q) =>
            $q->where('date', '>=', now()->toDateString())
        )->where('status', BookingStatus::Confirmed->value);
    }

    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    // ─── Helpers ───────────────────────────────────────────────────────────

    public function canCancel(): bool
    {
        return $this->status === BookingStatus::Confirmed
            && $this->classInstance->start_date_time->diffInHours(now()) <= -4;
    }

    public function isLateCancel(): bool
    {
        return abs($this->classInstance->start_date_time->diffInHours(now())) < 4;
    }
}
