<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InstructorProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'title', 'bio', 'teaching_philosophy',
        'specializations', 'certifications', 'years_experience',
        'intro_video_url', 'instagram_handle', 'private_session_rate',
        'offers_private_sessions', 'availability', 'sort_order', 'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'specializations'         => 'array',
            'certifications'          => 'array',
            'availability'            => 'array',
            'offers_private_sessions' => 'boolean',
            'is_featured'             => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true)->orderBy('sort_order');
    }
}
