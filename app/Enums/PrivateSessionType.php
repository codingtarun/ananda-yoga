<?php

declare(strict_types=1);

namespace App\Enums;

enum PrivateSessionType: string
{
    case DiscoveryCall       = 'discovery_call';
    case PersonalPractice    = 'personal_practice';
    case Therapeutic         = 'therapeutic';
    case FourSessionPackage  = 'four_session_package';
    case MonthlyMentorship   = 'monthly_mentorship';

    public function label(): string
    {
        return match($this) {
            self::DiscoveryCall      => 'Discovery Call (Free)',
            self::PersonalPractice   => 'Personal Practice Session',
            self::Therapeutic        => 'Therapeutic Yoga Consultation',
            self::FourSessionPackage => '4-Session Package',
            self::MonthlyMentorship  => 'Monthly Mentorship',
        };
    }

    public function price(): float
    {
        return match($this) {
            self::DiscoveryCall      => 0.00,
            self::PersonalPractice   => 2500.00,
            self::Therapeutic        => 3500.00,
            self::FourSessionPackage => 8000.00,
            self::MonthlyMentorship  => 12000.00,
        };
    }

    public function durationMinutes(): int
    {
        return match($this) {
            self::DiscoveryCall      => 15,
            self::PersonalPractice   => 60,
            self::Therapeutic        => 90,
            self::FourSessionPackage => 60,
            self::MonthlyMentorship  => 60,
        };
    }
}
