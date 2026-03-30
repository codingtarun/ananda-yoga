<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use App\Models\Video;
use App\Models\VideoCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class VideoSeeder extends Seeder
{
    public function run(): void
    {
        $categories  = VideoCategory::pluck('id', 'slug');
        $instructors = User::whereIn('email', [
            'meera@anandayoga.in', 'arjun@anandayoga.in', 'priya@anandayoga.in',
            'vikram@anandayoga.in', 'rohan@anandayoga.in', 'lakshmi@anandayoga.in',
            'devansh@anandayoga.in', 'ananya@anandayoga.in',
        ])->pluck('id', 'email');

        $videos = [
            // ── Yoga Classes ────────────────────────────────────────────────
            ['title' => 'Morning Hatha Sun Salutation Series',                'category' => 'yoga-classes', 'instructor' => 'meera@anandayoga.in',   'style' => 'hatha',      'level' => 'all_levels',    'duration' => 45,  'focus' => 'flexibility',    'is_free' => true,  'views' => 4820],
            ['title' => 'Foundations of Hatha Yoga',                          'category' => 'yoga-classes', 'instructor' => 'meera@anandayoga.in',   'style' => 'hatha',      'level' => 'beginner',      'duration' => 60,  'focus' => null,             'is_free' => true,  'views' => 3210],
            ['title' => 'Classic Vinyasa Flow – Intermediate',                'category' => 'yoga-classes', 'instructor' => 'arjun@anandayoga.in',   'style' => 'vinyasa',    'level' => 'intermediate',  'duration' => 60,  'focus' => 'flexibility',    'is_free' => false, 'views' => 2890],
            ['title' => 'Ashtanga Primary Series Full Practice',              'category' => 'yoga-classes', 'instructor' => 'arjun@anandayoga.in',   'style' => 'ashtanga',   'level' => 'advanced',      'duration' => 90,  'focus' => 'strength',       'is_free' => false, 'views' => 1540],
            ['title' => 'Yin Yoga for Hip Opening',                           'category' => 'yoga-classes', 'instructor' => 'priya@anandayoga.in',   'style' => 'yin',        'level' => 'all_levels',    'duration' => 75,  'focus' => 'flexibility',    'is_free' => true,  'views' => 5200],
            ['title' => 'Deep Yin for the Lower Back',                        'category' => 'yoga-classes', 'instructor' => 'priya@anandayoga.in',   'style' => 'yin',        'level' => 'all_levels',    'duration' => 60,  'focus' => 'back_pain',      'is_free' => false, 'views' => 3670],
            ['title' => 'Power Yoga Cardio Flow',                             'category' => 'yoga-classes', 'instructor' => 'vikram@anandayoga.in',  'style' => 'power',      'level' => 'intermediate',  'duration' => 60,  'focus' => 'core',           'is_free' => false, 'views' => 2100],
            ['title' => 'Restorative Yoga for Deep Rest',                     'category' => 'yoga-classes', 'instructor' => 'priya@anandayoga.in',   'style' => 'restorative','level' => 'all_levels',    'duration' => 75,  'focus' => 'stress_relief',  'is_free' => true,  'views' => 4100],
            ['title' => 'Kundalini Yoga – Awakening the Spine',               'category' => 'yoga-classes', 'instructor' => 'rohan@anandayoga.in',   'style' => 'kundalini',  'level' => 'all_levels',    'duration' => 90,  'focus' => null,             'is_free' => false, 'views' => 1890],
            ['title' => 'Vinyasa for Arm Balances',                           'category' => 'yoga-classes', 'instructor' => 'devansh@anandayoga.in', 'style' => 'vinyasa',    'level' => 'advanced',      'duration' => 75,  'focus' => 'balance',        'is_free' => false, 'views' => 1650],
            ['title' => 'Gentle Morning Yoga for Seniors',                    'category' => 'yoga-classes', 'instructor' => 'lakshmi@anandayoga.in', 'style' => 'hatha',      'level' => 'beginner',      'duration' => 45,  'focus' => 'flexibility',    'is_free' => true,  'views' => 3300],
            ['title' => 'Full Body Vinyasa – 30 Minutes',                     'category' => 'yoga-classes', 'instructor' => 'arjun@anandayoga.in',   'style' => 'vinyasa',    'level' => 'intermediate',  'duration' => 30,  'focus' => null,             'is_free' => false, 'views' => 2750],
            ['title' => 'Iyengar Yoga Fundamentals',                          'category' => 'yoga-classes', 'instructor' => 'lakshmi@anandayoga.in', 'style' => 'iyengar',    'level' => 'beginner',      'duration' => 60,  'focus' => null,             'is_free' => false, 'views' => 980],
            ['title' => 'Therapeutic Yoga for Back Pain',                     'category' => 'yoga-classes', 'instructor' => 'lakshmi@anandayoga.in', 'style' => 'therapeutic','level' => 'all_levels',    'duration' => 60,  'focus' => 'back_pain',      'is_free' => false, 'views' => 4400],
            ['title' => 'Prenatal Yoga – First Trimester',                    'category' => 'yoga-classes', 'instructor' => 'ananya@anandayoga.in',  'style' => 'prenatal',   'level' => 'all_levels',    'duration' => 45,  'focus' => null,             'is_free' => false, 'views' => 2100],
            ['title' => 'Evening Wind-Down Yin Flow',                         'category' => 'yoga-classes', 'instructor' => 'priya@anandayoga.in',   'style' => 'yin',        'level' => 'all_levels',    'duration' => 60,  'focus' => 'stress_relief',  'is_free' => false, 'views' => 3800],
            ['title' => 'Core Strength Power Yoga',                           'category' => 'yoga-classes', 'instructor' => 'vikram@anandayoga.in',  'style' => 'power',      'level' => 'intermediate',  'duration' => 45,  'focus' => 'core',           'is_free' => false, 'views' => 1900],
            ['title' => 'Yoga Nidra – Yogic Sleep',                          'category' => 'yoga-classes', 'instructor' => 'meera@anandayoga.in',   'style' => 'nidra',      'level' => 'all_levels',    'duration' => 45,  'focus' => 'stress_relief',  'is_free' => true,  'views' => 6200],
            ['title' => 'Handstand Foundations',                              'category' => 'yoga-classes', 'instructor' => 'devansh@anandayoga.in', 'style' => 'vinyasa',    'level' => 'intermediate',  'duration' => 60,  'focus' => 'balance',        'is_free' => false, 'views' => 2300],
            ['title' => 'Hatha Yoga Complete 90-Minute Practice',             'category' => 'yoga-classes', 'instructor' => 'meera@anandayoga.in',   'style' => 'hatha',      'level' => 'intermediate',  'duration' => 90,  'focus' => null,             'is_free' => false, 'views' => 1700],

            // ── Meditation ──────────────────────────────────────────────────
            ['title' => '10-Minute Breathing Meditation for Beginners',       'category' => 'meditation',   'instructor' => 'meera@anandayoga.in',   'style' => 'meditation', 'level' => 'beginner',      'duration' => 10,  'focus' => 'stress_relief',  'is_free' => true,  'views' => 8900],
            ['title' => 'Body Scan Relaxation Meditation',                    'category' => 'meditation',   'instructor' => 'meera@anandayoga.in',   'style' => 'meditation', 'level' => 'all_levels',    'duration' => 20,  'focus' => 'stress_relief',  'is_free' => true,  'views' => 5100],
            ['title' => 'Loving-Kindness Meditation (Metta)',                 'category' => 'meditation',   'instructor' => 'meera@anandayoga.in',   'style' => 'meditation', 'level' => 'all_levels',    'duration' => 25,  'focus' => null,             'is_free' => false, 'views' => 3400],
            ['title' => 'Yoga Nidra for Stress Relief – 30 Minutes',         'category' => 'meditation',   'instructor' => 'rohan@anandayoga.in',   'style' => 'meditation', 'level' => 'all_levels',    'duration' => 30,  'focus' => 'stress_relief',  'is_free' => false, 'views' => 4200],
            ['title' => 'Morning Intention Setting Meditation',               'category' => 'meditation',   'instructor' => 'meera@anandayoga.in',   'style' => 'meditation', 'level' => 'beginner',      'duration' => 15,  'focus' => null,             'is_free' => false, 'views' => 2800],
            ['title' => 'Mantra Meditation: So Hum',                         'category' => 'meditation',   'instructor' => 'rohan@anandayoga.in',   'style' => 'meditation', 'level' => 'all_levels',    'duration' => 20,  'focus' => null,             'is_free' => false, 'views' => 1900],
            ['title' => 'Deep Sleep Meditation – Yoga Nidra 45 min',         'category' => 'meditation',   'instructor' => 'rohan@anandayoga.in',   'style' => 'nidra',      'level' => 'all_levels',    'duration' => 45,  'focus' => 'stress_relief',  'is_free' => false, 'views' => 5500],

            // ── Pranayama ────────────────────────────────────────────────────
            ['title' => 'Nadi Shodhana – Alternate Nostril Breathing',        'category' => 'pranayama',    'instructor' => 'rohan@anandayoga.in',   'style' => 'pranayama',  'level' => 'beginner',      'duration' => 20,  'focus' => 'stress_relief',  'is_free' => true,  'views' => 6700],
            ['title' => 'Kapalabhati – Breath of Fire for Energy',            'category' => 'pranayama',    'instructor' => 'rohan@anandayoga.in',   'style' => 'pranayama',  'level' => 'intermediate',  'duration' => 25,  'focus' => null,             'is_free' => false, 'views' => 3200],
            ['title' => 'Ujjayi Breath – The Ocean Breath Tutorial',          'category' => 'pranayama',    'instructor' => 'meera@anandayoga.in',   'style' => 'pranayama',  'level' => 'beginner',      'duration' => 15,  'focus' => null,             'is_free' => true,  'views' => 4100],
            ['title' => 'Bhramari – Humming Bee Breath for Anxiety',          'category' => 'pranayama',    'instructor' => 'rohan@anandayoga.in',   'style' => 'pranayama',  'level' => 'all_levels',    'duration' => 20,  'focus' => 'stress_relief',  'is_free' => false, 'views' => 2400],
            ['title' => 'Complete Pranayama Practice – 60 Minutes',           'category' => 'pranayama',    'instructor' => 'rohan@anandayoga.in',   'style' => 'pranayama',  'level' => 'intermediate',  'duration' => 60,  'focus' => null,             'is_free' => false, 'views' => 1100],

            // ── Tutorials ────────────────────────────────────────────────────
            ['title' => 'How to Do Downward Dog Correctly',                   'category' => 'tutorials',    'instructor' => 'lakshmi@anandayoga.in', 'style' => 'hatha',      'level' => 'beginner',      'duration' => 15,  'focus' => null,             'is_free' => true,  'views' => 9800],
            ['title' => 'Mastering Chaturanga Dandasana',                     'category' => 'tutorials',    'instructor' => 'arjun@anandayoga.in',   'style' => 'vinyasa',    'level' => 'intermediate',  'duration' => 20,  'focus' => 'strength',       'is_free' => true,  'views' => 7200],
            ['title' => 'Crow Pose (Bakasana) Step by Step',                  'category' => 'tutorials',    'instructor' => 'devansh@anandayoga.in', 'style' => 'vinyasa',    'level' => 'intermediate',  'duration' => 25,  'focus' => 'balance',        'is_free' => false, 'views' => 5600],
            ['title' => 'Headstand (Sirsasana) – Safe Approach',              'category' => 'tutorials',    'instructor' => 'lakshmi@anandayoga.in', 'style' => 'hatha',      'level' => 'advanced',      'duration' => 30,  'focus' => 'balance',        'is_free' => false, 'views' => 3400],
            ['title' => 'Warrior I, II & III – Alignment Deep Dive',          'category' => 'tutorials',    'instructor' => 'lakshmi@anandayoga.in', 'style' => 'hatha',      'level' => 'beginner',      'duration' => 30,  'focus' => 'strength',       'is_free' => true,  'views' => 4800],
            ['title' => 'Full Wheel (Urdhva Dhanurasana) Prep',               'category' => 'tutorials',    'instructor' => 'devansh@anandayoga.in', 'style' => 'vinyasa',    'level' => 'advanced',      'duration' => 35,  'focus' => 'flexibility',    'is_free' => false, 'views' => 2900],
            ['title' => 'Using Blocks: Getting More from Every Pose',         'category' => 'tutorials',    'instructor' => 'lakshmi@anandayoga.in', 'style' => 'iyengar',    'level' => 'beginner',      'duration' => 20,  'focus' => null,             'is_free' => true,  'views' => 3100],

            // ── Talks & Philosophy ────────────────────────────────────────────
            ['title' => 'Introduction to the Yoga Sutras of Patanjali',       'category' => 'talks-philosophy','instructor' => 'meera@anandayoga.in', 'style' => 'meditation', 'level' => 'all_levels',   'duration' => 45,  'focus' => null,             'is_free' => true,  'views' => 2100],
            ['title' => 'The 8 Limbs of Yoga Explained',                      'category' => 'talks-philosophy','instructor' => 'meera@anandayoga.in', 'style' => 'meditation', 'level' => 'all_levels',   'duration' => 60,  'focus' => null,             'is_free' => false, 'views' => 1800],
            ['title' => 'Ayurvedic Principles for Yoga Practitioners',        'category' => 'talks-philosophy','instructor' => 'rohan@anandayoga.in', 'style' => 'meditation', 'level' => 'all_levels',   'duration' => 50,  'focus' => null,             'is_free' => false, 'views' => 1200],
            ['title' => 'Understanding the Chakra System',                    'category' => 'talks-philosophy','instructor' => 'rohan@anandayoga.in', 'style' => 'meditation', 'level' => 'all_levels',   'duration' => 55,  'focus' => null,             'is_free' => false, 'views' => 1650],
            ['title' => 'The History and Origins of Yoga',                    'category' => 'talks-philosophy','instructor' => 'meera@anandayoga.in', 'style' => 'meditation', 'level' => 'all_levels',   'duration' => 40,  'focus' => null,             'is_free' => true,  'views' => 980],

            // ── Challenges ──────────────────────────────────────────────────
            ['title' => '7-Day Morning Yoga Challenge – Day 1',               'category' => 'challenges',   'instructor' => 'meera@anandayoga.in',   'style' => 'hatha',      'level' => 'beginner',      'duration' => 30,  'focus' => null,             'is_free' => false, 'views' => 3400],
            ['title' => '7-Day Morning Yoga Challenge – Day 2',               'category' => 'challenges',   'instructor' => 'meera@anandayoga.in',   'style' => 'hatha',      'level' => 'beginner',      'duration' => 30,  'focus' => null,             'is_free' => false, 'views' => 2900],
            ['title' => '7-Day Morning Yoga Challenge – Day 3',               'category' => 'challenges',   'instructor' => 'meera@anandayoga.in',   'style' => 'hatha',      'level' => 'beginner',      'duration' => 30,  'focus' => null,             'is_free' => false, 'views' => 2700],
            ['title' => '21-Day Flexibility Challenge – Week 1 Intro',        'category' => 'challenges',   'instructor' => 'priya@anandayoga.in',   'style' => 'yin',        'level' => 'all_levels',    'duration' => 45,  'focus' => 'flexibility',    'is_free' => false, 'views' => 2200],
            ['title' => '30-Day Vinyasa Journey – Day 1 Foundation',          'category' => 'challenges',   'instructor' => 'arjun@anandayoga.in',   'style' => 'vinyasa',    'level' => 'intermediate',  'duration' => 45,  'focus' => null,             'is_free' => false, 'views' => 1900],
        ];

        foreach ($videos as $v) {
            $title = $v['title'];
            $slug  = Str::slug($title);

            // Ensure unique slug
            $count = Video::where('slug', 'like', $slug . '%')->count();
            if ($count > 0) {
                $slug .= '-' . ($count + 1);
            }

            Video::firstOrCreate(
                ['slug' => Str::slug($title)],
                [
                    'uuid'              => (string) Str::uuid(),
                    'title'             => $title,
                    'slug'              => $slug,
                    'description'       => "A {$v['duration']}-minute {$v['style']} class for {$v['level']} practitioners. " . fake()->paragraph(2),
                    'video_category_id' => $categories[$v['category']] ?? $categories['yoga-classes'],
                    'instructor_id'     => $instructors[$v['instructor']] ?? $instructors['meera@anandayoga.in'],
                    'style'             => $v['style'],
                    'level'             => $v['level'],
                    'duration_minutes'  => $v['duration'],
                    'focus_area'        => $v['focus'],
                    'video_provider'    => 'vimeo',
                    'video_id'          => (string) rand(100000000, 999999999),
                    'is_free'           => $v['is_free'],
                    'is_published'      => true,
                    'published_at'      => now()->subDays(rand(1, 240)),
                    'views_count'       => $v['views'],
                    'avg_rating'        => round(rand(40, 50) / 10, 1),
                    'ratings_count'     => (int)($v['views'] * 0.08),
                    'favorites_count'   => (int)($v['views'] * 0.12),
                    'tags'              => [$v['style'], $v['level'], 'yoga'],
                ]
            );
        }

        $this->command->info('Created ' . count($videos) . ' videos.');
    }
}
