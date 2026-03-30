<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\MembershipStatus;
use App\Models\Membership;
use App\Models\MembershipPlan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Membership>
 */
class MembershipFactory extends Factory
{
    public function definition(): array
    {
        $startsAt = fake()->dateTimeBetween('-6 months', 'now');

        return [
            'user_id'            => User::factory(),
            'membership_plan_id' => MembershipPlan::factory(),
            'status'             => MembershipStatus::Active->value,
            'starts_at'          => $startsAt->format('Y-m-d'),
            'expires_at'         => (clone $startsAt)->modify('+30 days')->format('Y-m-d'),
            'renews_at'          => (clone $startsAt)->modify('+30 days')->format('Y-m-d'),
            'credits_remaining'  => null,
            'credits_used'       => 0,
            'auto_renew'         => true,
        ];
    }

    public function active(): static
    {
        return $this->state(fn () => [
            'status'     => MembershipStatus::Active->value,
            'expires_at' => now()->addDays(15)->format('Y-m-d'),
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn () => [
            'status'     => MembershipStatus::Expired->value,
            'expires_at' => now()->subDays(10)->format('Y-m-d'),
        ]);
    }
}
