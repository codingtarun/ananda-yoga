<?php

declare(strict_types=1);

namespace App\Enums;

enum ClassLevel: string
{
    case Beginner     = 'beginner';
    case Intermediate = 'intermediate';
    case Advanced     = 'advanced';
    case AllLevels    = 'all_levels';

    public function label(): string
    {
        return match($this) {
            self::Beginner     => 'Beginner',
            self::Intermediate => 'Intermediate',
            self::Advanced     => 'Advanced',
            self::AllLevels    => 'All Levels',
        };
    }

    public function tailwindBadgeClass(): string
    {
        return match($this) {
            self::Beginner     => 'bg-sage-100 text-sage-700',
            self::Intermediate => 'bg-gold-100 text-gold-700',
            self::Advanced     => 'bg-terracotta-100 text-terracotta-700',
            self::AllLevels    => 'bg-warm-100 text-warm-600',
        };
    }
}
