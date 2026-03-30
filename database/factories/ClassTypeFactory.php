<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\YogaStyle;
use App\Enums\ClassLevel;
use App\Models\ClassType;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<ClassType>
 */
class ClassTypeFactory extends Factory
{
    public function definition(): array
    {
        $style = fake()->randomElement(YogaStyle::cases());
        $level = fake()->randomElement(ClassLevel::cases());

        return [
            'name'             => $style->label() . ' - ' . $level->label(),
            'slug'             => Str::slug($style->label() . '-' . $level->label() . '-' . fake()->unique()->numberBetween(1, 999)),
            'description'      => fake()->paragraph(3),
            'style'            => $style->value,
            'level'            => $level->value,
            'duration_minutes' => fake()->randomElement([45, 60, 75, 90]),
            'capacity'         => fake()->randomElement([10, 12, 15, 18, 20]),
            'drop_in_price'    => 500.00,
            'is_online'        => fake()->boolean(30),
            'is_in_studio'     => true,
            'color_code'       => $style->colorCode(),
            'is_active'        => true,
            'what_to_bring'    => ['yoga mat', 'water bottle', 'comfortable clothes'],
            'props_needed'     => [],
        ];
    }
}
