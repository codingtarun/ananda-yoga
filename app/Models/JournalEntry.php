<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JournalEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'booking_id', 'date', 'mood', 'energy_level',
        'body_awareness', 'notes', 'class_name', 'intentions', 'highlights',
    ];

    protected function casts(): array
    {
        return [
            'date'       => 'date',
            'intentions' => 'array',
            'highlights' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
