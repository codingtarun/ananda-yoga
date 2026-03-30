<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\ClassSchedule;
use App\Models\ClassType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ClassSchedule>
 */
class ClassScheduleFactory extends Factory
{
    public function definition(): array
    {
        $startHour = fake()->randomElement([6, 7, 8, 9, 10, 16, 17, 18, 19]);
        $duration  = fake()->randomElement([60, 75, 90]);

        return [
            'class_type_id'  => ClassType::factory(),
            'instructor_id'  => User::factory()->instructor(),
            'day_of_week'    => fake()->numberBetween(0, 6),
            'start_time'     => sprintf('%02d:00:00', $startHour),
            'end_time'       => sprintf('%02d:%02d:00', intdiv($startHour * 60 + $duration, 60), ($startHour * 60 + $duration) % 60),
            'location'       => fake()->randomElement(['Main Studio', 'Meditation Room', 'Rooftop', 'Online']),
            'is_recurring'   => true,
            'is_active'      => true,
        ];
    }
}
