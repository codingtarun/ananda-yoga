<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\YogaStyle;
use App\Enums\ClassLevel;
use App\Models\User;
use App\Models\Video;
use App\Models\VideoCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Video>
 */
class VideoFactory extends Factory
{
    public function definition(): array
    {
        $style    = fake()->randomElement(YogaStyle::cases());
        $level    = fake()->randomElement(ClassLevel::cases());
        $duration = fake()->randomElement([15, 20, 30, 45, 60, 75, 90]);

        $titles = [
            "Morning {$style->label()} Flow",
            "{$level->label()} {$style->label()} Practice",
            "Deep Stretch {$style->label()}",
            "30-Minute {$style->label()} Reset",
            "Full Body {$style->label()} Session",
            "{$style->label()} for Stress Relief",
            "Energizing {$style->label()} Flow",
            "Relaxing {$style->label()} Cool Down",
            "Core Strength {$style->label()}",
            "Hip Opening {$style->label()} Class",
        ];

        $title = fake()->randomElement($titles);

        return [
            'title'             => $title,
            'slug'              => Str::slug($title) . '-' . fake()->unique()->numberBetween(1, 9999),
            'description'       => fake()->paragraph(3),
            'video_category_id' => VideoCategory::factory(),
            'instructor_id'     => User::factory()->instructor(),
            'style'             => $style->value,
            'level'             => $level->value,
            'duration_minutes'  => $duration,
            'focus_area'        => fake()->optional()->randomElement(['back_pain', 'flexibility', 'stress_relief', 'core', 'balance', 'hips', 'shoulders']),
            'props_needed'      => fake()->randomElements(['mat', 'blocks', 'strap', 'blanket', 'bolster'], fake()->numberBetween(0, 2)),
            'video_provider'    => 'vimeo',
            'video_id'          => (string) fake()->numberBetween(100000000, 999999999),
            'thumbnail_url'     => null,
            'is_free'           => fake()->boolean(15), // 15% free
            'is_published'      => true,
            'published_at'      => fake()->dateTimeBetween('-8 months', 'now'),
            'views_count'       => fake()->numberBetween(0, 5000),
            'favorites_count'   => fake()->numberBetween(0, 500),
            'avg_rating'        => fake()->randomFloat(2, 3.5, 5.0),
            'ratings_count'     => fake()->numberBetween(0, 200),
            'tags'              => fake()->randomElements(['morning', 'evening', 'energizing', 'relaxing', 'strength', 'flexibility', 'breath', 'meditation'], fake()->numberBetween(2, 4)),
        ];
    }

    public function free(): static
    {
        return $this->state(fn () => ['is_free' => true]);
    }
}
