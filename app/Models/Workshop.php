<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Workshop extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid', 'title', 'slug', 'description', 'what_you_will_learn',
        'who_its_for', 'instructor_id', 'date', 'start_time', 'end_time',
        'duration_minutes', 'price', 'capacity', 'spots_remaining',
        'is_online', 'is_in_studio', 'zoom_link', 'meeting_id',
        'recording_url', 'hero_image', 'status', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'date'         => 'date',
            'price'        => 'decimal:2',
            'is_online'    => 'boolean',
            'is_in_studio' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(fn (Workshop $w) => $w->uuid ??= (string) Str::uuid());
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(WorkshopRegistration::class);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('status', 'upcoming')
            ->where('is_published', true)
            ->where('date', '>=', today())
            ->orderBy('date');
    }
}
