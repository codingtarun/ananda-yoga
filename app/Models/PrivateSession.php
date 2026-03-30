<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PrivateSessionType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class PrivateSession extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid', 'student_id', 'instructor_id', 'date', 'start_time',
        'duration_minutes', 'session_type', 'focus', 'intake_notes',
        'zoom_link', 'meeting_id', 'practice_plan_pdf', 'session_summary',
        'amount', 'status', 'cancelled_at', 'cancellation_reason',
    ];

    protected function casts(): array
    {
        return [
            'date'         => 'date',
            'session_type' => PrivateSessionType::class,
            'amount'       => 'decimal:2',
            'cancelled_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(fn (PrivateSession $s) => $s->uuid ??= (string) Str::uuid());
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function payment(): HasOne
    {
        return $this->morphOne(Payment::class, 'payable');
    }

    public function scopeUpcoming($query)
    {
        return $query->where('date', '>=', today())
            ->where('status', 'scheduled')
            ->orderBy('date')->orderBy('start_time');
    }
}
