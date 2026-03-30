<?php

declare(strict_types=1);

namespace App\Enums;

enum ExperienceLevel: string
{
    case Beginner     = 'beginner';
    case Intermediate = 'intermediate';
    case Advanced     = 'advanced';

    public function label(): string
    {
        return match($this) {
            self::Beginner     => 'Beginner (0-2 years)',
            self::Intermediate => 'Intermediate (2-5 years)',
            self::Advanced     => 'Advanced (5+ years)',
        };
    }
}
