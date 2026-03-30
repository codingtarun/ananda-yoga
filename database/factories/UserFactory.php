<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\UserRole;
use App\Enums\ExperienceLevel;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        $country       = fake()->randomElement(['India', 'United Kingdom', 'Germany', 'Australia', 'United States', 'France', 'Canada', 'Netherlands', 'Italy', 'Spain']);
        $experienceLevel = fake()->randomElement(ExperienceLevel::cases());

        return [
            'name'               => fake()->name(),
            'email'              => fake()->unique()->safeEmail(),
            'phone'              => fake()->optional(0.7)->phoneNumber(),
            'role'               => UserRole::Student->value,
            'email_verified_at'  => now(),
            'password'           => static::$password ??= Hash::make('password'),
            'remember_token'     => Str::random(10),
            'country'            => $country,
            'city'               => fake()->city(),
            'date_of_birth'      => fake()->dateTimeBetween('-55 years', '-18 years')->format('Y-m-d'),
            'experience_level'   => $experienceLevel->value,
            'goals'              => fake()->randomElements(
                ['flexibility', 'stress_relief', 'strength', 'mindfulness', 'weight_loss', 'back_pain_relief', 'better_sleep', 'spiritual_growth'],
                fake()->numberBetween(1, 4)
            ),
            'preferred_styles'   => fake()->randomElements(
                ['hatha', 'vinyasa', 'yin', 'restorative', 'meditation', 'pranayama', 'power', 'ashtanga'],
                fake()->numberBetween(1, 3)
            ),
            'is_active'          => true,
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn () => ['email_verified_at' => null]);
    }

    public function student(): static
    {
        return $this->state(fn () => ['role' => UserRole::Student->value]);
    }

    public function instructor(): static
    {
        return $this->state(fn () => [
            'role'             => UserRole::Instructor->value,
            'experience_level' => ExperienceLevel::Advanced->value,
        ]);
    }

    public function admin(): static
    {
        return $this->state(fn () => [
            'role'  => UserRole::Admin->value,
            'name'  => 'Meera Sharma',
            'email' => 'admin@anandayoga.in',
        ]);
    }

    public function indian(): static
    {
        $indianNames = [
            'Priya Sharma', 'Rahul Kumar', 'Ananya Singh', 'Vikram Patel', 'Deepika Nair',
            'Arjun Gupta', 'Kavita Reddy', 'Rohan Joshi', 'Neha Mishra', 'Aditya Verma',
            'Sneha Iyer', 'Suresh Mehta', 'Pooja Agarwal', 'Manish Rao', 'Nisha Desai',
        ];
        return $this->state(fn () => [
            'name'    => fake()->randomElement($indianNames),
            'country' => 'India',
            'city'    => fake()->randomElement(['Mumbai', 'Delhi', 'Bangalore', 'Chennai', 'Pune', 'Rishikesh', 'Haridwar', 'Jaipur']),
        ]);
    }

    public function international(): static
    {
        return $this->state(function () {
            $data = fake()->randomElement([
                ['country' => 'United Kingdom', 'city' => fake()->randomElement(['London', 'Manchester', 'Edinburgh', 'Bristol'])],
                ['country' => 'Germany', 'city' => fake()->randomElement(['Berlin', 'Munich', 'Hamburg', 'Frankfurt'])],
                ['country' => 'Australia', 'city' => fake()->randomElement(['Sydney', 'Melbourne', 'Brisbane', 'Perth'])],
                ['country' => 'United States', 'city' => fake()->randomElement(['New York', 'Los Angeles', 'Chicago', 'San Francisco'])],
                ['country' => 'France', 'city' => fake()->randomElement(['Paris', 'Lyon', 'Marseille', 'Nice'])],
                ['country' => 'Netherlands', 'city' => fake()->randomElement(['Amsterdam', 'Rotterdam', 'Utrecht'])],
                ['country' => 'Canada', 'city' => fake()->randomElement(['Toronto', 'Vancouver', 'Montreal'])],
            ]);
            return $data;
        });
    }
}
