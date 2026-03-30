<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\VideoCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<VideoCategory>
 */
class VideoCategoryFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->randomElement([
            'Yoga Classes', 'Meditation', 'Pranayama', 'Workshops',
            'Tutorials', 'Talks & Philosophy', 'Challenges',
        ]);

        return [
            'name'        => $name,
            'slug'        => Str::slug($name),
            'description' => fake()->sentence(),
            'icon'        => 'play-circle',
            'is_active'   => true,
            'sort_order'  => fake()->numberBetween(0, 10),
        ];
    }
}
