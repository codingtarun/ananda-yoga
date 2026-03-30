<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\MembershipPlan;
use Illuminate\Database\Seeder;

class MembershipPlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name'                      => 'Drop-in Class',
                'slug'                      => 'drop-in',
                'description'               => 'Single class access. Perfect for trying us out or when your schedule is unpredictable.',
                'price'                     => 500.00,
                'billing_cycle'             => 'one_time',
                'validity_days'             => 1,
                'class_credits'             => 1,
                'includes_online'           => true,
                'includes_studio'           => true,
                'includes_on_demand'        => false,
                'includes_private_sessions' => 0,
                'is_intro_offer'            => false,
                'is_featured'               => false,
                'is_best_value'             => false,
                'features'                  => ['1 class (online or in-studio)', 'Class booking via app', 'Post-class recording (online only)'],
                'sort_order'                => 1,
            ],
            [
                'name'                      => '5-Class Pack',
                'slug'                      => '5-class-pack',
                'description'               => 'Flexible class pack valid for 2 months. Great for occasional practitioners.',
                'price'                     => 2000.00,
                'billing_cycle'             => 'one_time',
                'validity_days'             => 60,
                'class_credits'             => 5,
                'includes_online'           => true,
                'includes_studio'           => true,
                'includes_on_demand'        => false,
                'includes_private_sessions' => 0,
                'is_intro_offer'            => false,
                'is_featured'               => false,
                'is_best_value'             => false,
                'features'                  => ['5 classes (₹400/class)', 'Valid for 2 months', 'Online & in-studio', 'Easy online booking'],
                'sort_order'                => 2,
            ],
            [
                'name'                      => '10-Class Pack',
                'slug'                      => '10-class-pack',
                'description'               => 'Commit a bit more and save more. Valid for 3 months.',
                'price'                     => 3500.00,
                'billing_cycle'             => 'one_time',
                'validity_days'             => 90,
                'class_credits'             => 10,
                'includes_online'           => true,
                'includes_studio'           => true,
                'includes_on_demand'        => false,
                'includes_private_sessions' => 0,
                'is_intro_offer'            => false,
                'is_featured'               => false,
                'is_best_value'             => false,
                'features'                  => ['10 classes (₹350/class)', 'Valid for 3 months', 'Online & in-studio', 'Priority booking'],
                'sort_order'                => 3,
            ],
            [
                'name'                      => 'Monthly Unlimited (Studio)',
                'slug'                      => 'monthly-unlimited-studio',
                'description'               => 'Unlimited in-studio classes every month. Best for local students.',
                'price'                     => 4500.00,
                'billing_cycle'             => 'monthly',
                'validity_days'             => 30,
                'class_credits'             => null, // unlimited
                'includes_online'           => false,
                'includes_studio'           => true,
                'includes_on_demand'        => false,
                'includes_private_sessions' => 0,
                'is_intro_offer'            => false,
                'is_featured'               => false,
                'is_best_value'             => false,
                'features'                  => ['Unlimited in-studio classes', 'Monthly auto-renewal', 'Pause up to 1 month/year', 'Member discounts on workshops'],
                'sort_order'                => 4,
            ],
            [
                'name'                      => 'Monthly Unlimited (Online)',
                'slug'                      => 'monthly-unlimited-online',
                'description'               => 'Unlimited live online classes + full on-demand library access. Perfect for international students.',
                'price'                     => 2000.00,
                'billing_cycle'             => 'monthly',
                'validity_days'             => 30,
                'class_credits'             => null, // unlimited
                'includes_online'           => true,
                'includes_studio'           => false,
                'includes_on_demand'        => true,
                'includes_private_sessions' => 0,
                'is_intro_offer'            => false,
                'is_featured'               => false,
                'is_best_value'             => false,
                'features'                  => ['Unlimited live online classes', 'Full on-demand library (350+ classes)', 'New content added weekly', 'Monthly auto-renewal'],
                'sort_order'                => 5,
            ],
            [
                'name'                      => 'Monthly All-Access',
                'slug'                      => 'monthly-all-access',
                'description'               => 'Everything included — studio, online, on-demand, AND one private session per month.',
                'price'                     => 6000.00,
                'billing_cycle'             => 'monthly',
                'validity_days'             => 30,
                'class_credits'             => null, // unlimited
                'includes_online'           => true,
                'includes_studio'           => true,
                'includes_on_demand'        => true,
                'includes_private_sessions' => 1,
                'is_intro_offer'            => false,
                'is_featured'               => true, // "Most Popular"
                'is_best_value'             => false,
                'features'                  => ['Unlimited studio + online classes', 'Full on-demand library', '1 private session per month', 'Priority booking for retreats & workshops', 'Member price on teacher training'],
                'sort_order'                => 6,
            ],
            [
                'name'                      => 'Annual All-Access',
                'slug'                      => 'annual-all-access',
                'description'               => 'Pay yearly and save 25%. The serious practitioner\'s choice.',
                'price'                     => 54000.00,
                'billing_cycle'             => 'annual',
                'validity_days'             => 365,
                'class_credits'             => null, // unlimited
                'includes_online'           => true,
                'includes_studio'           => true,
                'includes_on_demand'        => true,
                'includes_private_sessions' => 12, // 1 per month
                'is_intro_offer'            => false,
                'is_featured'               => false,
                'is_best_value'             => true, // "Best Value"
                'features'                  => ['Everything in All-Access', '25% savings vs monthly', '12 private sessions (1/month)', 'Complimentary retreat early access', 'Ananda Yoga branded mat'],
                'sort_order'                => 7,
            ],
            [
                'name'                      => 'New Student Intro Week',
                'slug'                      => 'new-student-intro',
                'description'               => 'First-time students only. 1 week of unlimited all-access classes to explore everything we offer.',
                'price'                     => 999.00,
                'billing_cycle'             => 'one_time',
                'validity_days'             => 7,
                'class_credits'             => null, // unlimited
                'includes_online'           => true,
                'includes_studio'           => true,
                'includes_on_demand'        => true,
                'includes_private_sessions' => 0,
                'is_intro_offer'            => true, // first-time only
                'is_featured'               => false,
                'is_best_value'             => false,
                'features'                  => ['7 days unlimited all-access', 'Studio + online classes', 'On-demand library', 'One-time offer for new students only'],
                'sort_order'                => 0,
            ],
        ];

        foreach ($plans as $plan) {
            MembershipPlan::firstOrCreate(
                ['slug' => $plan['slug']],
                array_merge($plan, ['is_active' => true])
            );
        }
    }
}
