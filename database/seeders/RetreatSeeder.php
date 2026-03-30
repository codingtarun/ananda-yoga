<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Retreat;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RetreatSeeder extends Seeder
{
    public function run(): void
    {
        $meera  = User::where('email', 'meera@anandayoga.in')->first();
        $arjun  = User::where('email', 'arjun@anandayoga.in')->first();
        $priya  = User::where('email', 'priya@anandayoga.in')->first();

        $retreats = [
            // Completed retreat
            [
                'title'          => '7-Day Himalayan Yoga & Meditation Retreat',
                'slug'           => '7-day-himalayan-yoga-meditation-retreat-2024',
                'description'    => 'An immersive week in the foothills of the Himalayas, combining classical Hatha yoga, pranayama, and deep meditation practices. Set in our tranquil Rishikesh ashram just steps from the Ganges, this retreat offers an authentic yogic experience away from the noise of modern life.',
                'location'       => 'Rishikesh, Uttarakhand, India',
                'venue_name'     => 'Ananda Yoga Ashram, Laxman Jhula',
                'instructor_id'  => $meera?->id,
                'start_date'     => '2024-11-04',
                'end_date'       => '2024-11-10',
                'capacity'       => 18,
                'spots_remaining' => 0,
                'status'         => 'completed',
                'is_published'   => true,
                'early_bird_deadline' => null,
                'pricing_tiers'  => [
                    ['name' => 'Shared Room', 'price' => 45000, 'description' => 'Double occupancy in comfortable ashram rooms'],
                    ['name' => 'Private Room', 'price' => 70000, 'description' => 'Private room with garden view'],
                ],
                'whats_included'     => ['7 nights accommodation', '3 Ayurvedic meals daily', 'All yoga & meditation sessions', 'Ganga Aarti ceremony', 'Cooking class', 'Nature excursion to Rajaji National Park', 'Post-retreat integration call'],
                'whats_not_included' => ['Flights to Dehradun or Rishikesh', 'Travel insurance', 'Personal toiletries', 'Optional spa treatments', 'Alcohol'],
                'deposit_percentage' => 50.00,
            ],
            // Upcoming retreat — standard pricing
            [
                'title'          => '5-Day Yin, Meditation & Sound Healing Retreat',
                'slug'           => '5-day-yin-meditation-sound-healing-retreat-2025',
                'description'    => 'A gentle, profound retreat for those seeking deep rest and reconnection. Priya Devi leads you through a carefully curated journey of Yin yoga, guided meditation, and evening sound baths with Tibetan singing bowls. This retreat is appropriate for all levels, including those with injuries or high stress.',
                'location'       => 'Dharamshala, Himachal Pradesh, India',
                'venue_name'     => 'Mountain Serenity Retreat Center',
                'instructor_id'  => $priya?->id,
                'start_date'     => now()->addDays(45)->toDateString(),
                'end_date'       => now()->addDays(49)->toDateString(),
                'capacity'       => 14,
                'spots_remaining' => 6,
                'status'         => 'upcoming',
                'is_published'   => true,
                'early_bird_deadline' => now()->addDays(14)->toDateString(),
                'early_bird_discount_percentage' => 15.00,
                'pricing_tiers'  => [
                    ['name' => 'Shared Room', 'price' => 38000, 'description' => 'Twin sharing with mountain views'],
                    ['name' => 'Private Room', 'price' => 55000, 'description' => 'Private room with Himalayan panorama'],
                    ['name' => 'Deluxe Tent', 'price' => 48000, 'description' => 'Premium glamping with ensuite'],
                ],
                'whats_included'     => ['5 nights accommodation', 'Organic vegetarian meals', 'All Yin yoga sessions', 'Daily guided meditations', 'Evening sound baths', 'Tibetan singing bowl experience', 'Tea ceremony'],
                'whats_not_included' => ['Flights', 'Local transport', 'Travel insurance', 'Personal expenses'],
                'deposit_percentage' => 50.00,
            ],
            // Future retreat — early bird pricing
            [
                'title'          => '10-Day Ashtanga & Ayurveda Immersion – Goa',
                'slug'           => '10-day-ashtanga-ayurveda-immersion-goa-2025',
                'description'    => 'Escape to the sun-kissed shores of Goa for a transformative 10-day deep dive into Ashtanga yoga and Ayurvedic healing. Arjun Nair leads Mysore-style morning practices, while our resident Ayurvedic doctor conducts personalized consultations, pulse diagnosis, and therapeutic treatments. Afternoons include philosophy discussions, cooking classes, beach walks, and plenty of free time to integrate.',
                'location'       => 'Arambol Beach, Goa, India',
                'venue_name'     => 'The Coastal Wellness Villa',
                'instructor_id'  => $arjun?->id,
                'start_date'     => now()->addDays(90)->toDateString(),
                'end_date'       => now()->addDays(99)->toDateString(),
                'capacity'       => 16,
                'spots_remaining' => 12,
                'status'         => 'upcoming',
                'is_published'   => true,
                'early_bird_deadline' => now()->addDays(45)->toDateString(),
                'early_bird_discount_percentage' => 20.00,
                'pricing_tiers'  => [
                    ['name' => 'Shared Villa Room', 'price' => 82000, 'description' => 'Ocean-view shared room with AC'],
                    ['name' => 'Private Villa Room', 'price' => 125000, 'description' => 'Private ocean-view suite with balcony'],
                    ['name' => 'Beachside Cottage', 'price' => 110000, 'description' => 'Private beach cottage 50m from sea'],
                ],
                'whats_included'     => ['10 nights beachside accommodation', '3 organic meals daily + afternoon snacks', 'Daily Mysore Ashtanga practice', 'Ayurvedic consultation + 2 treatments', 'Philosophy talks', 'Goa spice farm excursion', 'Sunset boat cruise', 'Airport transfer (Goa)'],
                'whats_not_included' => ['Flights', 'Additional Ayurvedic treatments', 'Travel insurance', 'Personal expenses', 'Alcohol', 'Activities outside the retreat'],
                'deposit_percentage' => 50.00,
            ],
        ];

        foreach ($retreats as $data) {
            Retreat::firstOrCreate(
                ['slug' => $data['slug']],
                array_merge($data, ['uuid' => (string) Str::uuid()])
            );
        }

        $this->command->info('Created ' . count($retreats) . ' retreats.');
    }
}
