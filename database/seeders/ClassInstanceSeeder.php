<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\ClassInstanceStatus;
use App\Models\ClassInstance;
use App\Models\ClassSchedule;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ClassInstanceSeeder extends Seeder
{
    public function run(): void
    {
        $schedules = ClassSchedule::with('classType')->where('is_active', true)->get();

        // Generate instances for the past 3 months and next 2 months
        $startDate = now()->subMonths(3)->startOfWeek();
        $endDate   = now()->addMonths(2)->endOfWeek();
        $current   = $startDate->copy();

        $created = 0;
        while ($current->lte($endDate)) {
            foreach ($schedules as $schedule) {
                if ((int)$current->format('w') !== $schedule->day_of_week) {
                    continue;
                }

                $date      = $current->format('Y-m-d');
                $isPast    = $current->lt(now());
                $capacity  = $schedule->classType->capacity;
                $booked    = $isPast ? (int)($capacity * fake()->randomFloat(1, 0.4, 1.0)) : (int)($capacity * fake()->randomFloat(1, 0.1, 0.7));

                $status = match(true) {
                    $isPast && fake()->boolean(95) => ClassInstanceStatus::Completed->value,
                    $isPast                        => ClassInstanceStatus::Cancelled->value,
                    default                        => ClassInstanceStatus::Scheduled->value,
                };

                ClassInstance::firstOrCreate(
                    ['class_schedule_id' => $schedule->id, 'date' => $date],
                    [
                        'uuid'            => (string) Str::uuid(),
                        'instructor_id'   => $schedule->instructor_id,
                        'start_time'      => $schedule->start_time,
                        'end_time'        => $schedule->end_time,
                        'capacity'        => $capacity,
                        'spots_remaining' => max(0, $capacity - $booked),
                        'status'          => $status,
                    ]
                );
                $created++;
            }
            $current->addDay();
        }

        $this->command->info("Created/verified {$created} class instances.");
    }
}
