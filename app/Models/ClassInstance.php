<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ClassInstanceStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Support\Str;

class ClassInstance extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid', 'class_schedule_id', 'instructor_id', 'date',
        'start_time', 'end_time', 'capacity', 'spots_remaining',
        'status', 'zoom_link', 'meeting_id', 'recording_url',
        'has_recording', 'recording_available', 'recording_expires_at',
        'cancellation_reason', 'cancelled_at', 'instructor_notes',
    ];

    protected function casts(): array
    {
        return [
            'date'                  => 'date',
            'status'                => ClassInstanceStatus::class,
            'has_recording'         => 'boolean',
            'recording_available'   => 'boolean',
            'recording_expires_at'  => 'datetime',
            'cancelled_at'          => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (ClassInstance $instance): void {
            $instance->uuid ??= (string) Str::uuid();
        });
    }

    // ─── Relationships ─────────────────────────────────────────────────────

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(ClassSchedule::class, 'class_schedule_id');
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function confirmedBookings(): HasMany
    {
        return $this->hasMany(Booking::class)->where('status', 'confirmed');
    }

    public function waitlistEntries(): HasMany
    {
        return $this->hasMany(WaitlistEntry::class);
    }

    // ─── Scopes ────────────────────────────────────────────────────────────

    public function scopeUpcoming($query)
    {
        return $query->where('date', '>=', now()->toDateString())
            ->where('status', ClassInstanceStatus::Scheduled->value)
            ->orderBy('date')->orderBy('start_time');
    }

    public function scopeToday($query)
    {
        return $query->whereDate('date', today());
    }

    public function scopeForInstructor($query, int $instructorId)
    {
        return $query->where('instructor_id', $instructorId);
    }

    public function scopeWithAvailableSpots($query)
    {
        return $query->where('spots_remaining', '>', 0);
    }

    // ─── Helpers ───────────────────────────────────────────────────────────

    public function isFull(): bool
    {
        return $this->spots_remaining <= 0;
    }

    public function isUpcoming(): bool
    {
        return $this->date->isFuture() && $this->status === ClassInstanceStatus::Scheduled;
    }

    public function startsWithinMinutes(int $minutes): bool
    {
        $startDateTime = $this->date->setTimeFromTimeString($this->start_time);
        return now()->diffInMinutes($startDateTime, false) <= $minutes
            && now()->diffInMinutes($startDateTime, false) >= 0;
    }

    public function getClassTypeAttribute(): ClassType
    {
        return $this->schedule->classType;
    }

    public function getStartDateTimeAttribute(): \Carbon\Carbon
    {
        return \Carbon\Carbon::parse($this->date->format('Y-m-d') . ' ' . $this->start_time);
    }

    public function decrementSpots(): void
    {
        $this->decrement('spots_remaining');
    }

    public function incrementSpots(): void
    {
        if ($this->spots_remaining < $this->capacity) {
            $this->increment('spots_remaining');
        }
    }
}
