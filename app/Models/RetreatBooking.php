<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class RetreatBooking extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid', 'retreat_id', 'user_id', 'pricing_tier', 'total_amount',
        'deposit_amount', 'balance_amount', 'status', 'special_requests',
        'dietary_preferences', 'cancelled_at', 'cancellation_reason',
    ];

    protected function casts(): array
    {
        return [
            'total_amount'        => 'decimal:2',
            'deposit_amount'      => 'decimal:2',
            'balance_amount'      => 'decimal:2',
            'dietary_preferences' => 'array',
            'cancelled_at'        => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(fn (RetreatBooking $b) => $b->uuid ??= (string) Str::uuid());
    }

    public function retreat(): BelongsTo
    {
        return $this->belongsTo(Retreat::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function payment(): HasOne
    {
        return $this->morphOne(Payment::class, 'payable');
    }
}
