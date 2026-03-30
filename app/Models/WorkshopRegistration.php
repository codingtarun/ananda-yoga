<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class WorkshopRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid', 'workshop_id', 'user_id', 'status', 'amount_paid', 'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'amount_paid'  => 'decimal:2',
            'cancelled_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(fn (WorkshopRegistration $r) => $r->uuid ??= (string) Str::uuid());
    }

    public function workshop(): BelongsTo
    {
        return $this->belongsTo(Workshop::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
