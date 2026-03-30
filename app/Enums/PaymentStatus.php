<?php

declare(strict_types=1);

namespace App\Enums;

enum PaymentStatus: string
{
    case Pending            = 'pending';
    case Paid               = 'paid';
    case Failed             = 'failed';
    case Refunded           = 'refunded';
    case PartiallyRefunded  = 'partially_refunded';

    public function label(): string
    {
        return match($this) {
            self::Pending           => 'Pending',
            self::Paid              => 'Paid',
            self::Failed            => 'Failed',
            self::Refunded          => 'Refunded',
            self::PartiallyRefunded => 'Partially Refunded',
        };
    }

    public function tailwindBadgeClass(): string
    {
        return match($this) {
            self::Pending           => 'bg-yellow-100 text-yellow-800',
            self::Paid              => 'bg-green-100 text-green-800',
            self::Failed            => 'bg-red-100 text-red-800',
            self::Refunded          => 'bg-blue-100 text-blue-800',
            self::PartiallyRefunded => 'bg-indigo-100 text-indigo-800',
        };
    }

    public function isSuccessful(): bool
    {
        return $this === self::Paid;
    }
}
