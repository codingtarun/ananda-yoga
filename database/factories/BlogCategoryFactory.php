<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\BlogCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<BlogCategory>
 */
class BlogCategoryFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->randomElement([
            'Yoga Practice', 'Wellness & Ayurveda', 'Beginner Guides',
            'Pose Tutorials', 'Yoga Philosophy', 'Student Stories', 'Studio News',
        ]);

        return [
            'name'       => $name,
            'slug'       => Str::slug($name),
            'description' => fake()->sentence(),
            'color_code' => fake()->hexColor(),
            'is_active'  => true,
            'sort_order' => fake()->numberBetween(0, 10),
        ];
    }
}
