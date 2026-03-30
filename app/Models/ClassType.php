<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\YogaStyle;
use App\Enums\ClassLevel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClassType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'style', 'level',
        'duration_minutes', 'capacity', 'drop_in_price',
        'is_online', 'is_in_studio', 'color_code', 'image',
        'what_to_bring', 'props_needed', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'style'         => YogaStyle::class,
            'level'         => ClassLevel::class,
            'what_to_bring' => 'array',
            'props_needed'  => 'array',
            'is_online'     => 'boolean',
            'is_in_studio'  => 'boolean',
            'is_active'     => 'boolean',
            'drop_in_price' => 'decimal:2',
        ];
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(ClassSchedule::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOnline($query)
    {
        return $query->where('is_online', true);
    }

    public function scopeInStudio($query)
    {
        return $query->where('is_in_studio', true);
    }

    public function scopeOfStyle($query, string $style)
    {
        return $query->where('style', $style);
    }

    public function scopeForLevel($query, string $level)
    {
        return $query->whereIn('level', [$level, ClassLevel::AllLevels->value]);
    }
}
