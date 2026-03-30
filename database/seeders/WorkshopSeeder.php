<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use App\Models\Workshop;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class WorkshopSeeder extends Seeder
{
    public function run(): void
    {
        $instructors = User::whereIn('email', [
            'meera@anandayoga.in', 'arjun@anandayoga.in', 'priya@anandayoga.in',
            'vikram@anandayoga.in', 'rohan@anandayoga.in', 'devansh@anandayoga.in',
        ])->pluck('id', 'email');

        $workshops = [
            // Completed workshops
            [
                'title'               => 'Arm Balances & Inversions: Foundations',
                'slug'                => 'arm-balances-inversions-foundations-2024-oct',
                'description'         => 'A 3-hour deep dive into the foundation skills needed for arm balances and inversions. We break down the anatomy, build the specific strength, and provide a progressive framework to develop poses like crow, side crow, headstand, and forearm balance.',
                'what_you_will_learn' => 'Core and shoulder engagement techniques, step-by-step approach to crow pose, foundations of headstand, the mindset of falling safely.',
                'who_its_for'         => 'Intermediate practitioners with at least 6 months of regular yoga experience.',
                'instructor_id'       => $instructors['devansh@anandayoga.in'],
                'date'                => now()->subMonths(2)->toDateString(),
                'start_time'          => '10:00:00',
                'end_time'            => '13:00:00',
                'duration_minutes'    => 180,
                'price'               => 2500.00,
                'capacity'            => 20,
                'spots_remaining'     => 0,
                'is_online'           => false,
                'is_in_studio'        => true,
                'status'              => 'completed',
                'is_published'        => true,
            ],
            [
                'title'               => 'Pranayama Intensive: The Science & Practice of Breath',
                'slug'                => 'pranayama-intensive-2024-nov',
                'description'         => 'A comprehensive 4-hour workshop exploring the ancient science of pranayama. Rohan Joshi shares 12 years of intensive practice, teaching the theory, physiology, and direct experience of the major pranayama techniques.',
                'what_you_will_learn' => 'Nadi Shodhana (alternate nostril), Kapalabhati, Bhastrika, Bhramari, Sitali, and advanced Kumbhaka (breath retention). Plus: how to create a personal pranayama practice.',
                'who_its_for'         => 'All levels welcome. No prior pranayama experience required.',
                'instructor_id'       => $instructors['rohan@anandayoga.in'],
                'date'                => now()->subMonths(1)->toDateString(),
                'start_time'          => '09:00:00',
                'end_time'            => '13:00:00',
                'duration_minutes'    => 240,
                'price'               => 3000.00,
                'capacity'            => 25,
                'spots_remaining'     => 3,
                'is_online'           => true,
                'is_in_studio'        => true,
                'status'              => 'completed',
                'is_published'        => true,
            ],
            // Upcoming workshops
            [
                'title'               => 'Yin Yoga & Sound Bath: Evening Immersion',
                'slug'                => 'yin-yoga-sound-bath-immersion-' . now()->addDays(14)->format('Y-m'),
                'description'         => 'A 3-hour evening immersion combining deep Yin yoga with a full sound bath using Tibetan singing bowls and crystal bowls. Perfect for releasing the accumulated tension of daily life and entering a state of profound rest. No experience required.',
                'what_you_will_learn' => 'Long-held Yin poses targeting hips, spine, and shoulders. How to work with the parasympathetic nervous system. The healing effects of sound on the body.',
                'who_its_for'         => 'Anyone who needs to decompress. All levels welcome. Those with injuries will especially benefit.',
                'instructor_id'       => $instructors['priya@anandayoga.in'],
                'date'                => now()->addDays(14)->toDateString(),
                'start_time'          => '18:00:00',
                'end_time'            => '21:00:00',
                'duration_minutes'    => 180,
                'price'               => 2000.00,
                'capacity'            => 18,
                'spots_remaining'     => 9,
                'is_online'           => false,
                'is_in_studio'        => true,
                'status'              => 'upcoming',
                'is_published'        => true,
            ],
            [
                'title'               => 'Handstand Masterclass: From Zero to Freestanding',
                'slug'                => 'handstand-masterclass-' . now()->addDays(21)->format('Y-m'),
                'description'         => 'Devansh Kapoor\'s legendary handstand workshop is back! In this 3.5-hour masterclass, you\'ll build the foundation, conditioning, and technique to work towards a freestanding handstand. Warning: this class is hard work and a lot of fun.',
                'what_you_will_learn' => 'Wrist preparation and strengthening, shoulder alignment, kick-up technique, wall-assisted progressions, spotting and spotting safely, and the mental game of inversions.',
                'who_its_for'         => 'Intermediate to advanced practitioners. At least 1 year of regular yoga practice recommended.',
                'instructor_id'       => $instructors['devansh@anandayoga.in'],
                'date'                => now()->addDays(21)->toDateString(),
                'start_time'          => '10:00:00',
                'end_time'            => '13:30:00',
                'duration_minutes'    => 210,
                'price'               => 3000.00,
                'capacity'            => 15,
                'spots_remaining'     => 5,
                'is_online'           => false,
                'is_in_studio'        => true,
                'status'              => 'upcoming',
                'is_published'        => true,
            ],
            [
                'title'               => 'Yoga & Ayurveda for Stress & Burnout (Online)',
                'slug'                => 'yoga-ayurveda-stress-burnout-online-' . now()->addDays(35)->format('Y-m'),
                'description'         => 'A 3-hour online workshop combining practical yoga sequences, pranayama, and Ayurvedic lifestyle strategies specifically designed for people experiencing stress, burnout, or adrenal fatigue. Meera draws on 10 years of teaching corporate wellness and traditional yoga.',
                'what_you_will_learn' => 'Yoga sequences that activate the rest-and-digest response. Pranayama for immediate nervous system regulation. Ayurvedic diet and lifestyle adjustments for Pitta and Vata imbalance. A simple daily self-care protocol.',
                'who_its_for'         => 'Anyone experiencing workplace stress, burnout, or overwhelm. All yoga levels welcome.',
                'instructor_id'       => $instructors['meera@anandayoga.in'],
                'date'                => now()->addDays(35)->toDateString(),
                'start_time'          => '10:00:00',
                'end_time'            => '13:00:00',
                'duration_minutes'    => 180,
                'price'               => 1500.00,
                'capacity'            => 50,
                'spots_remaining'     => 28,
                'is_online'           => true,
                'is_in_studio'        => false,
                'status'              => 'upcoming',
                'is_published'        => true,
            ],
        ];

        foreach ($workshops as $data) {
            Workshop::firstOrCreate(
                ['slug' => $data['slug']],
                array_merge($data, ['uuid' => (string) Str::uuid()])
            );
        }

        $this->command->info('Created ' . count($workshops) . ' workshops.');
    }
}
