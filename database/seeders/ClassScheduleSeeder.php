<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\ClassSchedule;
use App\Models\ClassType;
use App\Models\User;
use Illuminate\Database\Seeder;

class ClassScheduleSeeder extends Seeder
{
    public function run(): void
    {
        // Map email → ClassType slug → day → time
        $instructors = User::whereIn('email', [
            'meera@anandayoga.in', 'arjun@anandayoga.in', 'priya@anandayoga.in',
            'vikram@anandayoga.in', 'ananya@anandayoga.in', 'rohan@anandayoga.in',
            'lakshmi@anandayoga.in', 'devansh@anandayoga.in',
        ])->pluck('id', 'email');

        $classTypes = ClassType::pluck('id', 'slug');

        // Day: 0=Sun, 1=Mon, 2=Tue, 3=Wed, 4=Thu, 5=Fri, 6=Sat
        $schedules = [
            // ─── Monday ──────────────────────────────────────────────────
            ['class_type_id' => $classTypes['morning-hatha-flow'],    'instructor_id' => $instructors['meera@anandayoga.in'],   'day_of_week' => 1, 'start_time' => '06:00', 'duration' => 60,  'location' => 'Main Studio'],
            ['class_type_id' => $classTypes['beginner-yoga'],          'instructor_id' => $instructors['lakshmi@anandayoga.in'], 'day_of_week' => 1, 'start_time' => '08:00', 'duration' => 60,  'location' => 'Main Studio'],
            ['class_type_id' => $classTypes['vinyasa-flow'],           'instructor_id' => $instructors['arjun@anandayoga.in'],   'day_of_week' => 1, 'start_time' => '10:00', 'duration' => 60,  'location' => 'Main Studio'],
            ['class_type_id' => $classTypes['guided-meditation'],      'instructor_id' => $instructors['meera@anandayoga.in'],   'day_of_week' => 1, 'start_time' => '16:00', 'duration' => 45,  'location' => 'Meditation Room', 'is_online' => true],
            ['class_type_id' => $classTypes['power-yoga'],             'instructor_id' => $instructors['vikram@anandayoga.in'],  'day_of_week' => 1, 'start_time' => '18:00', 'duration' => 60,  'location' => 'Main Studio'],

            // ─── Tuesday ─────────────────────────────────────────────────
            ['class_type_id' => $classTypes['ashtanga-mysore'],        'instructor_id' => $instructors['arjun@anandayoga.in'],   'day_of_week' => 2, 'start_time' => '06:00', 'duration' => 90,  'location' => 'Main Studio'],
            ['class_type_id' => $classTypes['morning-hatha-flow'],     'instructor_id' => $instructors['lakshmi@anandayoga.in'], 'day_of_week' => 2, 'start_time' => '08:00', 'duration' => 60,  'location' => 'Main Studio'],
            ['class_type_id' => $classTypes['yin-yoga'],               'instructor_id' => $instructors['priya@anandayoga.in'],   'day_of_week' => 2, 'start_time' => '10:00', 'duration' => 75,  'location' => 'Main Studio', 'is_online' => true],
            ['class_type_id' => $classTypes['pranayama-breathwork'],   'instructor_id' => $instructors['rohan@anandayoga.in'],   'day_of_week' => 2, 'start_time' => '16:00', 'duration' => 60,  'location' => 'Meditation Room', 'is_online' => true],
            ['class_type_id' => $classTypes['vinyasa-flow'],           'instructor_id' => $instructors['devansh@anandayoga.in'], 'day_of_week' => 2, 'start_time' => '18:00', 'duration' => 60,  'location' => 'Main Studio'],

            // ─── Wednesday ───────────────────────────────────────────────
            ['class_type_id' => $classTypes['morning-hatha-flow'],     'instructor_id' => $instructors['meera@anandayoga.in'],   'day_of_week' => 3, 'start_time' => '06:00', 'duration' => 60,  'location' => 'Main Studio', 'is_online' => true],
            ['class_type_id' => $classTypes['beginner-yoga'],          'instructor_id' => $instructors['ananya@anandayoga.in'],  'day_of_week' => 3, 'start_time' => '08:00', 'duration' => 60,  'location' => 'Main Studio'],
            ['class_type_id' => $classTypes['kundalini-yoga'],         'instructor_id' => $instructors['rohan@anandayoga.in'],   'day_of_week' => 3, 'start_time' => '10:00', 'duration' => 90,  'location' => 'Main Studio'],
            ['class_type_id' => $classTypes['restorative-yoga'],       'instructor_id' => $instructors['priya@anandayoga.in'],   'day_of_week' => 3, 'start_time' => '17:00', 'duration' => 75,  'location' => 'Main Studio', 'is_online' => true],
            ['class_type_id' => $classTypes['advanced-vinyasa'],       'instructor_id' => $instructors['arjun@anandayoga.in'],   'day_of_week' => 3, 'start_time' => '19:00', 'duration' => 90,  'location' => 'Main Studio'],

            // ─── Thursday ────────────────────────────────────────────────
            ['class_type_id' => $classTypes['ashtanga-mysore'],        'instructor_id' => $instructors['arjun@anandayoga.in'],   'day_of_week' => 4, 'start_time' => '06:00', 'duration' => 90,  'location' => 'Main Studio'],
            ['class_type_id' => $classTypes['prenatal-yoga'],          'instructor_id' => $instructors['ananya@anandayoga.in'],  'day_of_week' => 4, 'start_time' => '09:00', 'duration' => 60,  'location' => 'Studio 2', 'is_online' => true],
            ['class_type_id' => $classTypes['power-yoga'],             'instructor_id' => $instructors['vikram@anandayoga.in'],  'day_of_week' => 4, 'start_time' => '11:00', 'duration' => 60,  'location' => 'Main Studio'],
            ['class_type_id' => $classTypes['guided-meditation'],      'instructor_id' => $instructors['meera@anandayoga.in'],   'day_of_week' => 4, 'start_time' => '16:00', 'duration' => 45,  'location' => 'Meditation Room', 'is_online' => true],
            ['class_type_id' => $classTypes['vinyasa-flow'],           'instructor_id' => $instructors['devansh@anandayoga.in'], 'day_of_week' => 4, 'start_time' => '18:00', 'duration' => 60,  'location' => 'Main Studio'],

            // ─── Friday ──────────────────────────────────────────────────
            ['class_type_id' => $classTypes['morning-hatha-flow'],     'instructor_id' => $instructors['lakshmi@anandayoga.in'], 'day_of_week' => 5, 'start_time' => '06:00', 'duration' => 60,  'location' => 'Main Studio', 'is_online' => true],
            ['class_type_id' => $classTypes['vinyasa-flow'],           'instructor_id' => $instructors['arjun@anandayoga.in'],   'day_of_week' => 5, 'start_time' => '08:00', 'duration' => 60,  'location' => 'Main Studio'],
            ['class_type_id' => $classTypes['yin-yoga'],               'instructor_id' => $instructors['priya@anandayoga.in'],   'day_of_week' => 5, 'start_time' => '10:00', 'duration' => 75,  'location' => 'Main Studio'],
            ['class_type_id' => $classTypes['pranayama-breathwork'],   'instructor_id' => $instructors['rohan@anandayoga.in'],   'day_of_week' => 5, 'start_time' => '17:00', 'duration' => 60,  'location' => 'Meditation Room'],
            ['class_type_id' => $classTypes['power-yoga'],             'instructor_id' => $instructors['vikram@anandayoga.in'],  'day_of_week' => 5, 'start_time' => '18:30', 'duration' => 60,  'location' => 'Main Studio'],

            // ─── Saturday ────────────────────────────────────────────────
            ['class_type_id' => $classTypes['ashtanga-mysore'],        'instructor_id' => $instructors['arjun@anandayoga.in'],   'day_of_week' => 6, 'start_time' => '06:00', 'duration' => 90,  'location' => 'Main Studio'],
            ['class_type_id' => $classTypes['beginner-yoga'],          'instructor_id' => $instructors['ananya@anandayoga.in'],  'day_of_week' => 6, 'start_time' => '08:00', 'duration' => 60,  'location' => 'Main Studio', 'is_online' => true],
            ['class_type_id' => $classTypes['advanced-vinyasa'],       'instructor_id' => $instructors['devansh@anandayoga.in'], 'day_of_week' => 6, 'start_time' => '10:00', 'duration' => 90,  'location' => 'Main Studio'],
            ['class_type_id' => $classTypes['kundalini-yoga'],         'instructor_id' => $instructors['rohan@anandayoga.in'],   'day_of_week' => 6, 'start_time' => '16:00', 'duration' => 90,  'location' => 'Main Studio'],
            ['class_type_id' => $classTypes['restorative-yoga'],       'instructor_id' => $instructors['priya@anandayoga.in'],   'day_of_week' => 6, 'start_time' => '18:00', 'duration' => 75,  'location' => 'Main Studio'],

            // ─── Sunday ──────────────────────────────────────────────────
            ['class_type_id' => $classTypes['morning-hatha-flow'],     'instructor_id' => $instructors['meera@anandayoga.in'],   'day_of_week' => 0, 'start_time' => '08:00', 'duration' => 60,  'location' => 'Main Studio', 'is_online' => true],
            ['class_type_id' => $classTypes['guided-meditation'],      'instructor_id' => $instructors['meera@anandayoga.in'],   'day_of_week' => 0, 'start_time' => '10:00', 'duration' => 45,  'location' => 'Meditation Room', 'is_online' => true],
            ['class_type_id' => $classTypes['yin-yoga'],               'instructor_id' => $instructors['priya@anandayoga.in'],   'day_of_week' => 0, 'start_time' => '17:00', 'duration' => 75,  'location' => 'Main Studio'],
        ];

        foreach ($schedules as $s) {
            $startTime  = $s['start_time'] . ':00';
            $startParts = explode(':', $s['start_time']);
            $endMinutes = (int)$startParts[0] * 60 + (int)$startParts[1] + $s['duration'];
            $endTime    = sprintf('%02d:%02d:00', intdiv($endMinutes, 60), $endMinutes % 60);

            ClassSchedule::firstOrCreate(
                [
                    'class_type_id' => $s['class_type_id'],
                    'day_of_week'   => $s['day_of_week'],
                    'start_time'    => $startTime,
                ],
                [
                    'instructor_id' => $s['instructor_id'],
                    'end_time'      => $endTime,
                    'location'      => $s['location'] ?? 'Main Studio',
                    'is_recurring'  => true,
                    'is_active'     => true,
                ]
            );
        }
    }
}
