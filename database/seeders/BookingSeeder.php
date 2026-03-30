<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\BookingStatus;
use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\ClassInstance;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $students         = User::where('role', UserRole::Student->value)->get();
        $pastInstances    = ClassInstance::where('status', 'completed')->limit(400)->get();
        $upcomingInstances = ClassInstance::where('status', 'scheduled')
            ->where('date', '>=', now()->toDateString())
            ->limit(200)
            ->get();

        $bookingCount = 0;

        // Seed past bookings (6 months history)
        foreach ($pastInstances as $instance) {
            $numBookings = rand(3, min($instance->capacity, 12));
            $selectedStudents = $students->random(min($numBookings, $students->count()));

            foreach ($selectedStudents as $student) {
                $statusRoll = rand(1, 100);
                $status = match(true) {
                    $statusRoll <= 75 => BookingStatus::Completed->value,
                    $statusRoll <= 85 => BookingStatus::Cancelled->value,
                    $statusRoll <= 90 => BookingStatus::NoShow->value,
                    default           => BookingStatus::Completed->value,
                };

                $isCancelled = $status === BookingStatus::Cancelled->value;

                try {
                    Booking::firstOrCreate(
                        ['user_id' => $student->id, 'class_instance_id' => $instance->id],
                        [
                            'uuid'                => (string) Str::uuid(),
                            'status'              => $status,
                            'payment_method'      => fake()->randomElement(['membership', 'class_pack', 'drop_in']),
                            'amount_paid'         => fake()->randomElement([0, 500, 400, 350]),
                            'attended'            => $status === BookingStatus::Completed->value,
                            'cancelled_at'        => $isCancelled ? now()->subDays(rand(1, 30)) : null,
                            'cancellation_reason' => $isCancelled ? fake()->randomElement(['Schedule conflict', 'Feeling unwell', 'Travel plans']) : null,
                            'is_late_cancel'      => $isCancelled && rand(0, 1),
                        ]
                    );
                    $bookingCount++;
                } catch (\Exception) {
                    // Skip duplicates
                }
            }
        }

        // Seed upcoming bookings
        foreach ($upcomingInstances as $instance) {
            $numBookings = rand(2, min($instance->capacity - $instance->spots_remaining, 10));
            if ($numBookings <= 0) continue;

            $selectedStudents = $students->random(min($numBookings, $students->count()));

            foreach ($selectedStudents as $student) {
                try {
                    Booking::firstOrCreate(
                        ['user_id' => $student->id, 'class_instance_id' => $instance->id],
                        [
                            'uuid'           => (string) Str::uuid(),
                            'status'         => BookingStatus::Confirmed->value,
                            'payment_method' => fake()->randomElement(['membership', 'class_pack', 'drop_in']),
                            'amount_paid'    => fake()->randomElement([0, 500, 400, 350]),
                            'attended'       => false,
                        ]
                    );
                    $bookingCount++;
                } catch (\Exception) {
                    // Skip duplicates
                }
            }
        }

        $this->command->info("Created {$bookingCount} bookings.");
    }
}
