<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\MembershipStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Membership extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid', 'user_id', 'membership_plan_id', 'status',
        'starts_at', 'expires_at', 'renews_at', 'credits_remaining',
        'credits_used', 'auto_renew', 'razorpay_subscription_id',
        'razorpay_plan_id', 'paused_at', 'pause_until', 'pause_count',
        'cancelled_at', 'cancellation_reason',
    ];

    protected function casts(): array
    {
        return [
            'status'     => MembershipStatus::class,
            'starts_at'  => 'date',
            'expires_at' => 'date',
            'renews_at'  => 'date',
            'pause_until' => 'date',
            'paused_at'  => 'datetime',
            'cancelled_at' => 'datetime',
            'auto_renew' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Membership $membership): void {
            $membership->uuid ??= (string) Str::uuid();
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(MembershipPlan::class, 'membership_plan_id');
    }

    public function payments(): HasMany
    {
        return $this->morphMany(Payment::class, 'payable');
    }

    public function scopeActive($query)
    {
        return $query->where('status', MembershipStatus::Active->value);
    }

    public function scopeExpiringSoon($query, int $days = 3)
    {
        return $query->where('status', MembershipStatus::Active->value)
            ->whereDate('expires_at', '<=', now()->addDays($days))
            ->whereDate('expires_at', '>=', now());
    }

    public function isActive(): bool
    {
        return $this->status === MembershipStatus::Active
            && ($this->expires_at === null || $this->expires_at->gte(today()));
    }

    public function hasCredits(): bool
    {
        return $this->credits_remaining === null || $this->credits_remaining > 0;
    }

    public function deductCredit(): void
    {
        if ($this->credits_remaining !== null && $this->credits_remaining > 0) {
            $this->decrement('credits_remaining');
            $this->increment('credits_used');
        }
    }
}
