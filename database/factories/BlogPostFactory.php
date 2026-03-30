<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<BlogPost>
 */
class BlogPostFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->randomElement([
            'Complete Guide to Your First Yoga Class',
            'Vinyasa vs Hatha: Which Style Is Right for You?',
            'How to Build a Morning Yoga Routine',
            'Understanding the 8 Limbs of Yoga',
            'Ayurvedic Morning Rituals for Energy and Clarity',
            'How Yoga Helps Manage Chronic Stress',
            'Top 10 Yoga Poses for Back Pain Relief',
            'Breathing Techniques to Calm Anxiety Instantly',
            'Yoga for Better Sleep: A Bedtime Practice Guide',
            'The Science Behind Yin Yoga and Fascia',
        ]);

        $body = implode("\n\n", array_map(fn () => fake()->paragraphs(fake()->numberBetween(3, 5), true), range(1, fake()->numberBetween(4, 8))));

        return [
            'title'                => $title,
            'slug'                 => Str::slug($title) . '-' . fake()->unique()->numberBetween(1, 9999),
            'body'                 => $body,
            'excerpt'              => fake()->paragraph(2),
            'author_id'            => User::factory()->instructor(),
            'blog_category_id'     => BlogCategory::factory(),
            'tags'                 => fake()->randomElements(['yoga', 'wellness', 'meditation', 'ayurveda', 'beginner', 'pranayama', 'philosophy', 'lifestyle'], fake()->numberBetween(2, 5)),
            'seo_title'            => $title . ' | Ananda Yoga',
            'seo_description'      => fake()->sentence(20),
            'is_published'         => true,
            'published_at'         => fake()->dateTimeBetween('-8 months', 'now'),
            'views_count'          => fake()->numberBetween(50, 10000),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => ['is_published' => false, 'published_at' => null]);
    }
}
