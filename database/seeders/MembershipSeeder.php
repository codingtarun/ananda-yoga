<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\MembershipStatus;
use App\Enums\UserRole;
use App\Models\Membership;
use App\Models\MembershipPlan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MembershipSeeder extends Seeder
{
    public function run(): void
    {
        $students = User::where('role', UserRole::Student->value)->get();
        $plans    = MembershipPlan::all()->keyBy('slug');

        // 70% of students have some kind of membership
        $studentsWithMembership = $students->random((int)($students->count() * 0.70));

        $planDistribution = [
            'drop-in'                  => 15,
            '5-class-pack'             => 20,
            '10-class-pack'            => 15,
            'monthly-unlimited-studio' => 15,
            'monthly-unlimited-online' => 20,
            'monthly-all-access'       => 10,
            'annual-all-access'        => 3,
            'new-student-intro'        => 2,
        ];

        foreach ($studentsWithMembership as $student) {
            // Pick a plan based on weighted distribution
            $planSlug = $this->weightedRandom($planDistribution);
            $plan     = $plans[$planSlug] ?? $plans['monthly-unlimited-online'];

            $startsAt = now()->subDays(rand(1, 90));

            $expiresAt = match($plan->billing_cycle->value) {
                'one_time' => $startsAt->copy()->addDays($plan->validity_days ?? 30),
                'monthly'  => $startsAt->copy()->addDays(30),
                'annual'   => $startsAt->copy()->addDays(365),
                default    => $startsAt->copy()->addDays(30),
            };

            $isActive = $expiresAt->isFuture() && rand(0, 100) > 15; // 85% of non-expired are active

            $status = match(true) {
                ! $isActive && $expiresAt->isPast() => MembershipStatus::Expired->value,
                ! $isActive                          => MembershipStatus::Cancelled->value,
                default                              => MembershipStatus::Active->value,
            };

            $creditsUsed      = $plan->class_credits ? rand(0, $plan->class_credits) : 0;
            $creditsRemaining = $plan->class_credits ? max(0, $plan->class_credits - $creditsUsed) : null;

            Membership::firstOrCreate(
                ['user_id' => $student->id, 'membership_plan_id' => $plan->id],
                [
                    'uuid'               => (string) Str::uuid(),
                    'status'             => $status,
                    'starts_at'          => $startsAt->toDateString(),
                    'expires_at'         => $expiresAt->toDateString(),
                    'renews_at'          => $plan->billing_cycle->isRecurring() ? $expiresAt->toDateString() : null,
                    'credits_remaining'  => $creditsRemaining,
                    'credits_used'       => $creditsUsed,
                    'auto_renew'         => $plan->billing_cycle->isRecurring(),
                ]
            );
        }

        $this->command->info('Created memberships for ' . $studentsWithMembership->count() . ' students.');
    }

    private function weightedRandom(array $weights): string
    {
        $total  = array_sum($weights);
        $random = rand(1, $total);
        $cumulative = 0;
        foreach ($weights as $key => $weight) {
            $cumulative += $weight;
            if ($random <= $cumulative) {
                return $key;
            }
        }
        return array_key_first($weights);
    }
}
