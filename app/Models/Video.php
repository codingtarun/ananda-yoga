<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\YogaStyle;
use App\Enums\ClassLevel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Video extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid', 'title', 'slug', 'description', 'video_category_id',
        'instructor_id', 'style', 'level', 'duration_minutes', 'focus_area',
        'props_needed', 'video_provider', 'video_id', 'video_url',
        'thumbnail_url', 'preview_url', 'is_free', 'is_published',
        'published_at', 'views_count', 'favorites_count', 'avg_rating',
        'ratings_count', 'tags',
    ];

    protected function casts(): array
    {
        return [
            'style'        => YogaStyle::class,
            'level'        => ClassLevel::class,
            'props_needed' => 'array',
            'tags'         => 'array',
            'is_free'      => 'boolean',
            'is_published' => 'boolean',
            'published_at' => 'datetime',
            'avg_rating'   => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Video $video): void {
            $video->uuid ??= (string) Str::uuid();
        });
    }

    // ─── Relationships ─────────────────────────────────────────────────────

    public function category(): BelongsTo
    {
        return $this->belongsTo(VideoCategory::class, 'video_category_id');
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites')
            ->withPivot(['progress_seconds', 'last_watched_at', 'user_rating', 'rated_at'])
            ->withTimestamps();
    }

    // ─── Scopes ────────────────────────────────────────────────────────────

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeFree($query)
    {
        return $query->where('is_free', true);
    }

    public function scopeOfStyle($query, string $style)
    {
        return $query->where('style', $style);
    }

    public function scopeForLevel($query, string $level)
    {
        return $query->whereIn('level', [$level, ClassLevel::AllLevels->value]);
    }

    public function scopeByDuration($query, int $min, int $max)
    {
        return $query->whereBetween('duration_minutes', [$min, $max]);
    }

    public function scopePopular($query)
    {
        return $query->orderByDesc('views_count');
    }

    // ─── Helpers ───────────────────────────────────────────────────────────

    public function getThumbnailUrlAttribute(?string $value): string
    {
        return $value ?? asset('images/video-placeholder.jpg');
    }

    public function getFormattedDurationAttribute(): string
    {
        $hours   = intdiv($this->duration_minutes, 60);
        $minutes = $this->duration_minutes % 60;

        if ($hours > 0) {
            return $minutes > 0 ? "{$hours}h {$minutes}m" : "{$hours}h";
        }
        return "{$minutes} min";
    }
}
