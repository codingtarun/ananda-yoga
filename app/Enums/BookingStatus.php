<?php

declare(strict_types=1);

namespace App\Enums;

enum BookingStatus: string
{
    case Confirmed  = 'confirmed';
    case Waitlisted = 'waitlisted';
    case Cancelled  = 'cancelled';
    case NoShow     = 'no_show';
    case Completed  = 'completed';

    public function label(): string
    {
        return match($this) {
            self::Confirmed  => 'Confirmed',
            self::Waitlisted => 'On Waitlist',
            self::Cancelled  => 'Cancelled',
            self::NoShow     => 'No Show',
            self::Completed  => 'Completed',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::Confirmed  => 'green',
            self::Waitlisted => 'yellow',
            self::Cancelled  => 'red',
            self::NoShow     => 'red',
            self::Completed  => 'blue',
        };
    }

    public function tailwindBadgeClass(): string
    {
        return match($this) {
            self::Confirmed  => 'bg-green-100 text-green-800',
            self::Waitlisted => 'bg-yellow-100 text-yellow-800',
            self::Cancelled  => 'bg-red-100 text-red-800',
            self::NoShow     => 'bg-red-100 text-red-800',
            self::Completed  => 'bg-blue-100 text-blue-800',
        };
    }

    public function isActive(): bool
    {
        return in_array($this, [self::Confirmed, self::Waitlisted]);
    }
}
