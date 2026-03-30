<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\InstructorProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InstructorProfile>
 */
class InstructorProfileFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id'               => User::factory()->instructor(),
            'title'                 => fake()->randomElement(['RYT-200', 'RYT-500', 'E-RYT-200', 'RYT-500, E-RYT-200']),
            'bio'                   => fake()->paragraphs(3, true),
            'teaching_philosophy'   => fake()->paragraph(4),
            'specializations'       => fake()->randomElements(['hatha', 'vinyasa', 'yin', 'meditation', 'pranayama', 'ashtanga', 'restorative', 'kundalini'], fake()->numberBetween(2, 4)),
            'certifications'        => fake()->randomElements(['RYT-200', 'RYT-500', 'E-RYT-200', 'RPYT', 'RCYT', 'Yoga Alliance', 'ACE certified'], fake()->numberBetween(1, 3)),
            'years_experience'      => fake()->numberBetween(2, 15),
            'offers_private_sessions' => true,
            'private_session_rate'  => fake()->randomElement([2000, 2500, 3000, 3500]),
            'sort_order'            => fake()->numberBetween(0, 10),
            'is_featured'           => false,
        ];
    }
}
