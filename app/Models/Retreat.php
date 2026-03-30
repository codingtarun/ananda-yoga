<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Retreat extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid', 'title', 'slug', 'description', 'itinerary', 'daily_schedule',
        'whats_included', 'whats_not_included', 'location', 'venue_name',
        'location_description', 'map_lat', 'map_lng', 'start_date', 'end_date',
        'instructor_id', 'pricing_tiers', 'capacity', 'spots_remaining',
        'deposit_percentage', 'early_bird_deadline', 'early_bird_discount_percentage',
        'images', 'hero_image', 'cancellation_policy', 'status', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'start_date'                    => 'date',
            'end_date'                      => 'date',
            'early_bird_deadline'           => 'date',
            'daily_schedule'                => 'array',
            'whats_included'                => 'array',
            'whats_not_included'            => 'array',
            'pricing_tiers'                 => 'array',
            'images'                        => 'array',
            'deposit_percentage'            => 'decimal:2',
            'early_bird_discount_percentage' => 'decimal:2',
            'map_lat'                       => 'decimal:8',
            'map_lng'                       => 'decimal:8',
            'is_published'                  => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Retreat $retreat): void {
            $retreat->uuid ??= (string) Str::uuid();
        });
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(RetreatBooking::class);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('status', 'upcoming')
            ->where('is_published', true)
            ->orderBy('start_date');
    }

    public function isEarlyBirdActive(): bool
    {
        return $this->early_bird_deadline !== null
            && today()->lte($this->early_bird_deadline);
    }

    public function getDurationDaysAttribute(): int
    {
        return $this->start_date->diffInDays($this->end_date) + 1;
    }
}
