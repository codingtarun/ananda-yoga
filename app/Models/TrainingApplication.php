<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class TrainingApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid', 'user_id', 'teacher_training_program_id', 'yoga_experience',
        'motivation', 'teaching_goals', 'current_practice_frequency',
        'has_completed_200hr', 'health_considerations', 'preferred_format',
        'status', 'admin_notes', 'reviewed_by', 'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'has_completed_200hr' => 'boolean',
            'reviewed_at'         => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(fn (TrainingApplication $a) => $a->uuid ??= (string) Str::uuid());
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(TeacherTrainingProgram::class, 'teacher_training_program_id');
    }

    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
