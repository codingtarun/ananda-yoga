<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Retreat;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Retreat>
 */
class RetreatFactory extends Factory
{
    public function definition(): array
    {
        $locations = [
            ['location' => 'Rishikesh, Uttarakhand', 'venue_name' => 'Ananda Yoga Ashram'],
            ['location' => 'Dharamshala, Himachal Pradesh', 'venue_name' => 'Mountain Serenity Retreat'],
            ['location' => 'Goa', 'venue_name' => 'Coastal Wellness Resort'],
        ];

        $loc       = fake()->randomElement($locations);
        $startDate = fake()->dateTimeBetween('+1 month', '+8 months');
        $endDate   = (clone $startDate)->modify('+' . fake()->randomElement([4, 5, 7, 10]) . ' days');
        $title     = fake()->randomElement([
            '7-Day Himalayan Yoga Retreat',
            '5-Day Yin & Meditation Immersion',
            '10-Day Detox & Yoga Journey',
            '4-Day Weekend Wellness Retreat',
            '7-Day Ashtanga Intensive',
        ]);

        return [
            'title'              => $title,
            'slug'               => Str::slug($title) . '-' . date('Y', $startDate->getTimestamp()),
            'description'        => fake()->paragraphs(4, true),
            'location'           => $loc['location'],
            'venue_name'         => $loc['venue_name'],
            'start_date'         => $startDate->format('Y-m-d'),
            'end_date'           => $endDate->format('Y-m-d'),
            'instructor_id'      => User::factory()->instructor(),
            'pricing_tiers'      => [
                ['name' => 'Shared Room', 'price' => 45000, 'description' => 'Double occupancy'],
                ['name' => 'Private Room', 'price' => 75000, 'description' => 'Single occupancy'],
                ['name' => 'Luxury Tent', 'price' => 65000, 'description' => 'Glamping experience'],
            ],
            'capacity'           => 20,
            'spots_remaining'    => fake()->numberBetween(3, 18),
            'deposit_percentage' => 50.00,
            'whats_included'     => ['Daily yoga classes', 'Ayurvedic meals', 'Accommodation', 'Nature excursions', 'Meditation sessions'],
            'whats_not_included' => ['Flights', 'Travel insurance', 'Personal expenses', 'Spa treatments'],
            'status'             => 'upcoming',
            'is_published'       => true,
        ];
    }

    public function completed(): static
    {
        return $this->state(fn () => [
            'status'     => 'completed',
            'start_date' => fake()->dateTimeBetween('-6 months', '-2 months')->format('Y-m-d'),
            'end_date'   => fake()->dateTimeBetween('-2 months', '-1 month')->format('Y-m-d'),
        ]);
    }
}
