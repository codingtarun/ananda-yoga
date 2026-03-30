<?php

declare(strict_types=1);

namespace App\Enums;

enum MembershipStatus: string
{
    case Active    = 'active';
    case Paused    = 'paused';
    case Expired   = 'expired';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match($this) {
            self::Active    => 'Active',
            self::Paused    => 'Paused',
            self::Expired   => 'Expired',
            self::Cancelled => 'Cancelled',
        };
    }

    public function tailwindBadgeClass(): string
    {
        return match($this) {
            self::Active    => 'bg-green-100 text-green-800',
            self::Paused    => 'bg-yellow-100 text-yellow-800',
            self::Expired   => 'bg-warm-100 text-warm-600',
            self::Cancelled => 'bg-red-100 text-red-800',
        };
    }

    public function canBook(): bool
    {
        return $this === self::Active;
    }
}
