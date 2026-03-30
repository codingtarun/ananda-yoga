<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class TeacherTrainingProgram extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid', 'title', 'slug', 'description', 'curriculum', 'format', 'hours',
        'duration_label', 'price_in_person', 'price_online', 'installment_options',
        'capacity', 'start_date', 'end_date', 'lead_instructor_id', 'accreditations',
        'brochure_pdf', 'daily_schedule_sample', 'accommodation_options',
        'hero_image', 'images', 'is_accepting_applications', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'start_date'                => 'date',
            'end_date'                  => 'date',
            'price_in_person'           => 'decimal:2',
            'price_online'              => 'decimal:2',
            'installment_options'       => 'array',
            'accreditations'            => 'array',
            'daily_schedule_sample'     => 'array',
            'accommodation_options'     => 'array',
            'images'                    => 'array',
            'is_accepting_applications' => 'boolean',
            'is_published'              => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(fn (TeacherTrainingProgram $p) => $p->uuid ??= (string) Str::uuid());
    }

    public function leadInstructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'lead_instructor_id');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(TrainingApplication::class);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeAcceptingApplications($query)
    {
        return $query->where('is_accepting_applications', true)->where('is_published', true);
    }
}
