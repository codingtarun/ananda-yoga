<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Testimonial>
 */
class TestimonialFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'         => fake()->name(),
            'location'     => fake()->city() . ', ' . fake()->country(),
            'occupation'   => fake()->jobTitle(),
            'content'      => fake()->paragraphs(2, true),
            'program_type' => fake()->randomElement(['regular', 'retreat', 'ytt', 'online', 'private', 'corporate']),
            'rating'       => fake()->randomElement([4, 5, 5, 5, 5]),
            'is_featured'  => fake()->boolean(30),
            'is_published' => true,
            'sort_order'   => fake()->numberBetween(0, 50),
        ];
    }
}
