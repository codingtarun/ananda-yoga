<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\User;
use App\Models\Workshop;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Workshop>
 */
class WorkshopFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->randomElement([
            'Arm Balances & Inversions Workshop',
            'Pranayama & Breathwork Intensive',
            'Yoga Philosophy: Patanjali\'s Sutras',
            'Restorative Yoga & Sound Bath',
            'Acroyoga Foundations',
            'Wheel Pose & Backbends Masterclass',
            'Introduction to Meditation & Mindfulness',
            'Kundalini Activation Workshop',
        ]);

        $date      = fake()->dateTimeBetween('-3 months', '+3 months');
        $startHour = fake()->randomElement([9, 10, 14, 15]);
        $duration  = fake()->randomElement([150, 180, 240]); // 2.5, 3, or 4 hours

        return [
            'title'                => $title,
            'slug'                 => Str::slug($title) . '-' . $date->format('Y-m'),
            'description'          => fake()->paragraphs(3, true),
            'what_you_will_learn'  => fake()->paragraphs(2, true),
            'who_its_for'          => fake()->sentence(),
            'instructor_id'        => User::factory()->instructor(),
            'date'                 => $date->format('Y-m-d'),
            'start_time'           => sprintf('%02d:00:00', $startHour),
            'end_time'             => sprintf('%02d:%02d:00', intdiv($startHour * 60 + $duration, 60), ($startHour * 60 + $duration) % 60),
            'duration_minutes'     => $duration,
            'price'                => fake()->randomElement([1500, 2000, 2500, 3000]),
            'capacity'             => fake()->randomElement([15, 20, 25]),
            'spots_remaining'      => fake()->numberBetween(2, 20),
            'is_online'            => fake()->boolean(40),
            'is_in_studio'         => true,
            'status'               => 'upcoming',
            'is_published'         => true,
        ];
    }

    public function completed(): static
    {
        return $this->state(fn () => [
            'status' => 'completed',
            'date'   => fake()->dateTimeBetween('-3 months', '-1 day')->format('Y-m-d'),
        ]);
    }
}
