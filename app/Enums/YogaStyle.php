<?php

declare(strict_types=1);

namespace App\Enums;

enum YogaStyle: string
{
    case Hatha       = 'hatha';
    case Vinyasa     = 'vinyasa';
    case Yin         = 'yin';
    case Restorative = 'restorative';
    case Power       = 'power';
    case Ashtanga    = 'ashtanga';
    case Iyengar     = 'iyengar';
    case Kundalini   = 'kundalini';
    case Meditation  = 'meditation';
    case Pranayama   = 'pranayama';
    case Prenatal    = 'prenatal';
    case Kids        = 'kids';
    case Therapeutic = 'therapeutic';
    case Nidra       = 'nidra'; // Yoga Nidra

    public function label(): string
    {
        return match($this) {
            self::Hatha       => 'Hatha Yoga',
            self::Vinyasa     => 'Vinyasa Flow',
            self::Yin         => 'Yin Yoga',
            self::Restorative => 'Restorative Yoga',
            self::Power       => 'Power Yoga',
            self::Ashtanga    => 'Ashtanga Yoga',
            self::Iyengar     => 'Iyengar Yoga',
            self::Kundalini   => 'Kundalini Yoga',
            self::Meditation  => 'Meditation',
            self::Pranayama   => 'Pranayama',
            self::Prenatal    => 'Prenatal Yoga',
            self::Kids        => 'Kids Yoga',
            self::Therapeutic => 'Therapeutic Yoga',
            self::Nidra       => 'Yoga Nidra',
        };
    }

    public function colorCode(): string
    {
        return match($this) {
            self::Hatha       => '#7D8B6A', // sage
            self::Vinyasa     => '#4A90D9', // blue
            self::Yin         => '#9B8DB4', // purple
            self::Restorative => '#C9A96E', // gold
            self::Power       => '#C67A54', // terracotta
            self::Ashtanga    => '#D47B5A', // orange-terracotta
            self::Iyengar     => '#6B7F5C', // deep sage
            self::Kundalini   => '#A67BC4', // violet
            self::Meditation  => '#7B9EBC', // soft blue
            self::Pranayama   => '#87BEAC', // teal
            self::Prenatal    => '#E8A5B0', // soft pink
            self::Kids        => '#F4C469', // yellow
            self::Therapeutic => '#8FA07E', // muted sage
            self::Nidra       => '#8B7BA8', // deep purple
        };
    }
}
