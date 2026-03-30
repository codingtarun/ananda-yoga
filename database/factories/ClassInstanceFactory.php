<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\ClassInstanceStatus;
use App\Models\ClassInstance;
use App\Models\ClassSchedule;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<ClassInstance>
 */
class ClassInstanceFactory extends Factory
{
    public function definition(): array
    {
        $capacity = fake()->randomElement([10, 12, 15, 18, 20]);
        $booked   = fake()->numberBetween(0, $capacity);
        $date     = fake()->dateTimeBetween('-6 months', '+2 months')->format('Y-m-d');

        return [
            'class_schedule_id' => ClassSchedule::factory(),
            'instructor_id'     => User::factory()->instructor(),
            'date'              => $date,
            'start_time'        => fake()->randomElement(['06:00:00', '08:00:00', '10:00:00', '16:00:00', '18:00:00']),
            'end_time'          => fake()->randomElement(['07:00:00', '09:30:00', '11:30:00', '17:30:00', '19:30:00']),
            'capacity'          => $capacity,
            'spots_remaining'   => $capacity - $booked,
            'status'            => ClassInstanceStatus::Scheduled->value,
        ];
    }

    public function past(): static
    {
        return $this->state(fn () => [
            'date'   => fake()->dateTimeBetween('-6 months', '-1 day')->format('Y-m-d'),
            'status' => ClassInstanceStatus::Completed->value,
        ]);
    }

    public function upcoming(): static
    {
        return $this->state(fn () => [
            'date'   => fake()->dateTimeBetween('+1 day', '+60 days')->format('Y-m-d'),
            'status' => ClassInstanceStatus::Scheduled->value,
        ]);
    }

    public function full(): static
    {
        return $this->state(fn (array $attr) => [
            'spots_remaining' => 0,
        ]);
    }
}
