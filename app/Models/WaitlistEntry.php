<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WaitlistEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'class_instance_id', 'position', 'status',
        'notified_at', 'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'notified_at' => 'datetime',
            'expires_at'  => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function classInstance(): BelongsTo
    {
        return $this->belongsTo(ClassInstance::class);
    }

    public function isExpired(): bool
    {
        return $this->status === 'notified'
            && $this->expires_at !== null
            && $this->expires_at->isPast();
    }
}
