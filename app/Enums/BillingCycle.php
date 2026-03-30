<?php

declare(strict_types=1);

namespace App\Enums;

enum BillingCycle: string
{
    case Monthly  = 'monthly';
    case Annual   = 'annual';
    case OneTime  = 'one_time';

    public function label(): string
    {
        return match($this) {
            self::Monthly => 'Monthly',
            self::Annual  => 'Annual',
            self::OneTime => 'One Time',
        };
    }

    public function isRecurring(): bool
    {
        return in_array($this, [self::Monthly, self::Annual]);
    }
}
