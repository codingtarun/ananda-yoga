<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogPostSeeder extends Seeder
{
    public function run(): void
    {
        $categories  = BlogCategory::pluck('id', 'slug');
        $instructors = User::whereIn('email', [
            'meera@anandayoga.in', 'arjun@anandayoga.in', 'priya@anandayoga.in',
            'rohan@anandayoga.in', 'lakshmi@anandayoga.in',
        ])->pluck('id', 'email');

        $posts = [
            // ── Beginner Guides ──────────────────────────────────────────────
            [
                'title'       => 'Complete Guide to Your First Yoga Class: What to Expect',
                'category'    => 'beginner-guides',
                'author'      => 'meera@anandayoga.in',
                'tags'        => ['beginner', 'first class', 'yoga basics', 'what to expect'],
                'days_ago'    => 240,
                'views'       => 8400,
            ],
            [
                'title'       => 'Yoga for Absolute Beginners: The 10 Poses You Need to Know',
                'category'    => 'beginner-guides',
                'author'      => 'lakshmi@anandayoga.in',
                'tags'        => ['beginner', 'foundation poses', 'yoga basics'],
                'days_ago'    => 210,
                'views'       => 6200,
            ],
            [
                'title'       => 'What to Wear to Yoga (And What to Avoid)',
                'category'    => 'beginner-guides',
                'author'      => 'meera@anandayoga.in',
                'tags'        => ['beginner', 'yoga clothing', 'yoga gear'],
                'days_ago'    => 180,
                'views'       => 4100,
            ],
            [
                'title'       => 'How Often Should You Practice Yoga as a Beginner?',
                'category'    => 'beginner-guides',
                'author'      => 'meera@anandayoga.in',
                'tags'        => ['beginner', 'yoga routine', 'frequency'],
                'days_ago'    => 150,
                'views'       => 3800,
            ],

            // ── Yoga Practice ────────────────────────────────────────────────
            [
                'title'       => 'Vinyasa vs Hatha Yoga: Which Style Is Right for You?',
                'category'    => 'yoga-practice',
                'author'      => 'arjun@anandayoga.in',
                'tags'        => ['vinyasa', 'hatha', 'yoga styles', 'comparison'],
                'days_ago'    => 220,
                'views'       => 9800,
            ],
            [
                'title'       => 'How to Build a Sustainable Home Yoga Practice',
                'category'    => 'yoga-practice',
                'author'      => 'meera@anandayoga.in',
                'tags'        => ['home practice', 'consistency', 'yoga routine'],
                'days_ago'    => 190,
                'views'       => 5600,
            ],
            [
                'title'       => 'The Benefits of Yin Yoga: What Happens When You Slow Down',
                'category'    => 'yoga-practice',
                'author'      => 'priya@anandayoga.in',
                'tags'        => ['yin yoga', 'benefits', 'connective tissue', 'flexibility'],
                'days_ago'    => 160,
                'views'       => 7200,
            ],
            [
                'title'       => 'Ashtanga vs Vinyasa: Understanding the Difference',
                'category'    => 'yoga-practice',
                'author'      => 'arjun@anandayoga.in',
                'tags'        => ['ashtanga', 'vinyasa', 'yoga styles'],
                'days_ago'    => 130,
                'views'       => 4300,
            ],
            [
                'title'       => 'Why Your Yoga Practice Feels Different Every Day',
                'category'    => 'yoga-practice',
                'author'      => 'meera@anandayoga.in',
                'tags'        => ['yoga mindset', 'body awareness', 'consistency'],
                'days_ago'    => 90,
                'views'       => 3100,
            ],
            [
                'title'       => 'How to Practice Yoga When You\'re Not Flexible',
                'category'    => 'yoga-practice',
                'author'      => 'lakshmi@anandayoga.in',
                'tags'        => ['flexibility', 'beginner', 'myths', 'yoga for everyone'],
                'days_ago'    => 60,
                'views'       => 5900,
            ],

            // ── Pose Tutorials ───────────────────────────────────────────────
            [
                'title'       => 'How to Master Crow Pose (Bakasana): A Step-by-Step Guide',
                'category'    => 'pose-tutorials',
                'author'      => 'devansh@anandayoga.in',
                'tags'        => ['crow pose', 'bakasana', 'arm balance', 'tutorial'],
                'days_ago'    => 200,
                'views'       => 12400,
            ],
            [
                'title'       => 'Downward Dog: The Pose Everyone Gets Wrong',
                'category'    => 'pose-tutorials',
                'author'      => 'lakshmi@anandayoga.in',
                'tags'        => ['downward dog', 'adho mukha svanasana', 'alignment', 'tutorial'],
                'days_ago'    => 170,
                'views'       => 10200,
            ],
            [
                'title'       => 'Building Up to Headstand: A Safe, Step-by-Step Approach',
                'category'    => 'pose-tutorials',
                'author'      => 'lakshmi@anandayoga.in',
                'tags'        => ['headstand', 'sirsasana', 'inversions', 'tutorial'],
                'days_ago'    => 140,
                'views'       => 8700,
            ],
            [
                'title'       => 'Pigeon Pose Deep Dive: Benefits, Modifications & Cautions',
                'category'    => 'pose-tutorials',
                'author'      => 'priya@anandayoga.in',
                'tags'        => ['pigeon pose', 'hip opening', 'yin yoga', 'tutorial'],
                'days_ago'    => 110,
                'views'       => 7400,
            ],

            // ── Wellness & Ayurveda ──────────────────────────────────────────
            [
                'title'       => 'Ayurvedic Morning Routine: How to Start Your Day with Ancient Wisdom',
                'category'    => 'wellness-ayurveda',
                'author'      => 'meera@anandayoga.in',
                'tags'        => ['ayurveda', 'morning routine', 'dinacharya', 'wellness'],
                'days_ago'    => 230,
                'views'       => 6800,
            ],
            [
                'title'       => 'The 3 Doshas Explained: Discover Your Ayurvedic Body Type',
                'category'    => 'wellness-ayurveda',
                'author'      => 'rohan@anandayoga.in',
                'tags'        => ['ayurveda', 'doshas', 'vata pitta kapha', 'body type'],
                'days_ago'    => 195,
                'views'       => 5400,
            ],
            [
                'title'       => 'Yoga and Sleep: How Your Practice Can Cure Insomnia',
                'category'    => 'wellness-ayurveda',
                'author'      => 'priya@anandayoga.in',
                'tags'        => ['sleep', 'insomnia', 'yoga nidra', 'restorative'],
                'days_ago'    => 165,
                'views'       => 8100,
            ],
            [
                'title'       => 'How Yoga Boosts Your Immune System (The Science)',
                'category'    => 'wellness-ayurveda',
                'author'      => 'lakshmi@anandayoga.in',
                'tags'        => ['immunity', 'science of yoga', 'health benefits'],
                'days_ago'    => 120,
                'views'       => 4700,
            ],

            // ── Yoga Philosophy ──────────────────────────────────────────────
            [
                'title'       => 'Understanding the 8 Limbs of Yoga: More Than Just Poses',
                'category'    => 'yoga-philosophy',
                'author'      => 'meera@anandayoga.in',
                'tags'        => ['ashtanga philosophy', '8 limbs', 'patanjali', 'yoga sutras'],
                'days_ago'    => 215,
                'views'       => 4200,
            ],
            [
                'title'       => 'What Does "Namaste" Really Mean?',
                'category'    => 'yoga-philosophy',
                'author'      => 'meera@anandayoga.in',
                'tags'        => ['namaste', 'yoga culture', 'Sanskrit', 'philosophy'],
                'days_ago'    => 175,
                'views'       => 6900,
            ],
            [
                'title'       => 'An Introduction to the Chakra System',
                'category'    => 'yoga-philosophy',
                'author'      => 'rohan@anandayoga.in',
                'tags'        => ['chakras', 'energy body', 'kundalini', 'philosophy'],
                'days_ago'    => 135,
                'views'       => 5100,
            ],

            // ── Student Stories ──────────────────────────────────────────────
            [
                'title'       => 'How Yoga Helped Me Manage Chronic Back Pain',
                'category'    => 'student-stories',
                'author'      => 'meera@anandayoga.in',
                'tags'        => ['back pain', 'student story', 'therapeutic yoga', 'healing'],
                'days_ago'    => 185,
                'views'       => 3900,
            ],
            [
                'title'       => 'From Gym Addict to Yogi: Vikram\'s Story',
                'category'    => 'student-stories',
                'author'      => 'vikram@anandayoga.in',
                'tags'        => ['student story', 'power yoga', 'transformation'],
                'days_ago'    => 145,
                'views'       => 2800,
            ],

            // ── Studio News ──────────────────────────────────────────────────
            [
                'title'       => 'Introducing Our New Yin Yoga & Sound Bath Series',
                'category'    => 'studio-news',
                'author'      => 'meera@anandayoga.in',
                'tags'        => ['new classes', 'yin yoga', 'sound bath', 'studio news'],
                'days_ago'    => 30,
                'views'       => 1800,
            ],
            [
                'title'       => "Ananda Yoga's 10th Anniversary: A Decade of Practice",
                'category'    => 'studio-news',
                'author'      => 'meera@anandayoga.in',
                'tags'        => ['anniversary', 'studio news', 'community'],
                'days_ago'    => 75,
                'views'       => 2200,
            ],
        ];

        foreach ($posts as $postData) {
            $title = $postData['title'];
            $slug  = Str::slug($title);

            $body    = $this->generateBlogBody($title);
            $excerpt = Str::limit(strip_tags($body), 200);

            BlogPost::firstOrCreate(
                ['slug' => $slug],
                [
                    'uuid'             => (string) Str::uuid(),
                    'title'            => $title,
                    'slug'             => $slug,
                    'body'             => $body,
                    'excerpt'          => $excerpt,
                    'author_id'        => $instructors[$postData['author']] ?? $instructors['meera@anandayoga.in'],
                    'blog_category_id' => $categories[$postData['category']],
                    'tags'             => $postData['tags'],
                    'seo_title'        => $title . ' | Ananda Yoga Blog',
                    'seo_description'  => $excerpt,
                    'is_published'     => true,
                    'published_at'     => now()->subDays($postData['days_ago']),
                    'views_count'      => $postData['views'],
                ]
            );
        }

        $this->command->info('Created ' . count($posts) . ' blog posts.');
    }

    private function generateBlogBody(string $title): string
    {
        $paragraphs = [
            "<p>Welcome to this deep dive into one of yoga's most transformative topics. Whether you're just beginning your journey or returning to the mat after a break, this guide is designed to meet you exactly where you are.</p>",
            "<p>Yoga is not just a physical practice — it is a complete system for living well. The ancient teachers understood that the body, mind, and breath are deeply interconnected, and that working with one inevitably transforms the others.</p>",
            "<h2>The Foundation: Why This Matters</h2>",
            "<p>When we talk about yoga, we're talking about a tradition that is thousands of years old, refined by countless practitioners who dedicated their lives to understanding the human experience. What they discovered is remarkable — and entirely accessible to you, starting today.</p>",
            "<p>The most common misconception about yoga is that you need to be flexible to practice it. This is completely backwards. Yoga is how you <em>become</em> flexible — not a test of flexibility you already have. The practice meets you where you are, always.</p>",
            "<h2>What the Research Says</h2>",
            "<p>Modern science has been catching up with what yogis have known for millennia. Studies show that a regular yoga practice reduces cortisol (the stress hormone), lowers blood pressure, improves sleep quality, and increases grey matter in the brain. These are not small effects — they are life-changing.</p>",
            "<p>A 2023 study published in the <em>Journal of Integrative Medicine</em> found that just 20 minutes of daily yoga practice produced measurable reductions in anxiety and improved cognitive function in participants over a 12-week period.</p>",
            "<h2>Practical Steps to Get Started</h2>",
            "<p>The best advice we can give you is simple: <strong>start where you are</strong>. Don't wait until you're more flexible, less busy, or have the perfect yoga mat. Begin now, with what you have.</p>",
            "<ul><li>Roll out your mat in the morning before checking your phone</li><li>Start with just 10-15 minutes — consistency matters more than duration</li><li>Focus on your breath more than the shape of your body</li><li>Be curious rather than competitive</li></ul>",
            "<p>Remember that every expert practitioner you admire was once exactly where you are now. The only difference between a beginner and an advanced yogi is time on the mat.</p>",
            "<h2>Common Mistakes to Avoid</h2>",
            "<p>In our years of teaching, we've seen some patterns that hold students back. The most common is comparing yourself to others in class. Your yoga practice is entirely personal. Your body has its own history, its own strengths and limitations, and its own path of unfolding.</p>",
            "<p>Another common mistake is forcing poses. Yoga should never be painful. Discomfort and sensation are part of the practice — pain is a signal to back off. Honor your body's intelligence.</p>",
            "<h2>The Bigger Picture</h2>",
            "<p>As you deepen your practice, you may find that yoga changes more than just your body. Students regularly report improvements in their relationships, their work performance, and their overall sense of meaning and purpose. This is the true gift of yoga — not just a flexible body, but a more flexible mind.</p>",
            "<p>We are honored to be part of your journey. Whether you practice with us at the studio, online, or on your own mat at home — you are part of the Ananda Yoga community.</p>",
            "<p><em>Namaste.</em></p>",
        ];

        return implode("\n\n", $paragraphs);
    }
}
