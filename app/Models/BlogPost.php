<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class BlogPost extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid', 'title', 'slug', 'body', 'excerpt', 'author_id',
        'blog_category_id', 'tags', 'featured_image', 'featured_image_alt',
        'seo_title', 'seo_description', 'og_image', 'is_published',
        'published_at', 'reading_time_minutes', 'views_count',
    ];

    protected function casts(): array
    {
        return [
            'tags'         => 'array',
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (BlogPost $post): void {
            $post->uuid ??= (string) Str::uuid();
        });

        static::saving(function (BlogPost $post): void {
            if (! $post->excerpt && $post->body) {
                $post->excerpt = Str::limit(strip_tags($post->body), 200);
            }
            if (! $post->seo_title) {
                $post->seo_title = $post->title;
            }
            // Estimate reading time (avg 200 words per minute)
            $wordCount                   = str_word_count(strip_tags($post->body ?? ''));
            $post->reading_time_minutes  = max(1, (int) ceil($wordCount / 200));
        });
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at');
    }

    public function scopeForCategory($query, int $categoryId)
    {
        return $query->where('blog_category_id', $categoryId);
    }

    public function getFeaturedImageUrlAttribute(): ?string
    {
        return $this->featured_image ? asset('storage/' . $this->featured_image) : null;
    }
}
