<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\ClassInstance;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id'           => User::factory(),
            'class_instance_id' => ClassInstance::factory(),
            'status'            => BookingStatus::Confirmed->value,
            'payment_method'    => fake()->randomElement(['membership', 'class_pack', 'drop_in']),
            'amount_paid'       => fake()->randomElement([0, 500, 400, 350]),
            'attended'          => false,
            'reminder_sent'     => false,
            'is_late_cancel'    => false,
        ];
    }

    public function completed(): static
    {
        return $this->state(fn () => [
            'status'   => BookingStatus::Completed->value,
            'attended' => true,
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn () => [
            'status'              => BookingStatus::Cancelled->value,
            'cancelled_at'        => now()->subDays(fake()->numberBetween(1, 30)),
            'cancellation_reason' => fake()->randomElement(['Schedule conflict', 'Feeling unwell', 'Travel plans changed', 'Personal emergency']),
        ]);
    }

    public function waitlisted(): static
    {
        return $this->state(fn () => [
            'status'            => BookingStatus::Waitlisted->value,
            'waitlist_position' => fake()->numberBetween(1, 5),
        ]);
    }
}
