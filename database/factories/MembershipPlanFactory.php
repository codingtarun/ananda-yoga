<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\BillingCycle;
use App\Models\MembershipPlan;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<MembershipPlan>
 */
class MembershipPlanFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->randomElement(['Drop-in Pass', '5-Class Pack', '10-Class Pack', 'Monthly Studio', 'Monthly Online']);

        return [
            'name'                      => $name,
            'slug'                      => Str::slug($name),
            'description'               => fake()->sentence(),
            'price'                     => fake()->randomElement([500, 2000, 3500, 4500, 2000]),
            'currency'                  => 'INR',
            'billing_cycle'             => BillingCycle::OneTime->value,
            'class_credits'             => 1,
            'includes_online'           => false,
            'includes_studio'           => true,
            'includes_on_demand'        => false,
            'includes_private_sessions' => 0,
            'is_intro_offer'            => false,
            'is_featured'               => false,
            'is_best_value'             => false,
            'is_active'                 => true,
            'sort_order'                => 0,
        ];
    }
}
