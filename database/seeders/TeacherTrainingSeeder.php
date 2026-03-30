<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\TeacherTrainingProgram;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TeacherTrainingSeeder extends Seeder
{
    public function run(): void
    {
        $meera  = User::where('email', 'meera@anandayoga.in')->first();
        $ananya = User::where('email', 'ananya@anandayoga.in')->first();

        $programs = [
            [
                'title'                    => '200-Hour Yoga Teacher Training – Rishikesh Immersion',
                'slug'                     => '200-hour-ytt-rishikesh-immersion',
                'description'              => 'Our flagship 200-hour teacher training is a life-changing, Yoga Alliance accredited program set in the spiritual heart of the yoga world — Rishikesh. Over 4 intensive weeks, you will receive comprehensive training in Hatha yoga, anatomy, philosophy, meditation, pranayama, and the art of teaching. Upon completion, you will be qualified to register as an RYT-200 with Yoga Alliance International.',
                'curriculum'               => "Module 1: Asana Practice & Anatomy (60 hrs)\n- Classical Hatha asanas with alignment and modifications\n- Anatomy and physiology for yoga teachers\n- Sequencing principles\n\nModule 2: Breathing & Energy (20 hrs)\n- Pranayama techniques and theory\n- The energetic body: chakras, nadis, prana vayus\n\nModule 3: Yoga Philosophy (20 hrs)\n- Patanjali's Yoga Sutras\n- Bhagavad Gita essentials\n- Ethics of teaching\n\nModule 4: Meditation (20 hrs)\n- Dharana and Dhyana\n- Various meditation techniques\n- Building a personal practice\n\nModule 5: Teaching Methodology (40 hrs)\n- Voice, cueing, and demonstration\n- Teaching from observation\n- Class planning and sequencing\n- Hands-on adjustments (with consent)\n- Teaching practicum\n\nModule 6: Ayurveda & Lifestyle (20 hrs)\n- Introduction to Ayurveda\n- Yoga and nutrition\n- Sustainable teaching practice\n\nExams, Teaching Practicum & Graduation (20 hrs)",
                'format'                   => 'in_person',
                'hours'                    => 200,
                'duration_label'           => '4 weeks (28 days)',
                'price_in_person'          => 150000.00,
                'price_online'             => 60000.00,
                'installment_options'      => [
                    ['type' => '2 installments', 'deposit' => 50000, 'balance' => 100000, 'balance_due' => '30 days before start'],
                    ['type' => '3 installments', 'deposit' => 50000, 'second' => 50000, 'third' => 50000],
                ],
                'capacity'                 => 15,
                'start_date'               => now()->addMonths(3)->startOfMonth()->toDateString(),
                'end_date'                 => now()->addMonths(3)->startOfMonth()->addDays(27)->toDateString(),
                'lead_instructor_id'       => $meera?->id,
                'accreditations'           => ['RYS-200 Yoga Alliance', 'Yoga Alliance International'],
                'hero_image'               => null,
                'is_accepting_applications' => true,
                'is_published'             => true,
                'daily_schedule_sample'    => [
                    '06:00' => 'Pranayama & Morning Meditation',
                    '07:30' => 'Asana Practice',
                    '09:30' => 'Breakfast',
                    '10:30' => 'Anatomy or Philosophy Class',
                    '12:30' => 'Lunch & Rest',
                    '14:30' => 'Teaching Methodology / Workshop',
                    '16:00' => 'Independent Study',
                    '17:00' => 'Evening Asana or Meditation',
                    '19:00' => 'Dinner',
                    '20:00' => 'Free Time / Optional Discussion',
                    '22:00' => 'Lights Out',
                ],
                'accommodation_options' => [
                    ['type' => 'Shared room', 'description' => 'Comfortable twin-sharing room in the ashram', 'price' => 15000],
                    ['type' => 'Private room', 'description' => 'Single occupancy ashram room with garden view', 'price' => 25000],
                ],
            ],
            [
                'title'                    => 'Prenatal Yoga Certification (RPYT)',
                'slug'                     => 'prenatal-yoga-certification-rpyt',
                'description'              => 'Become a certified Prenatal Yoga Teacher (RPYT) with this comprehensive 2-week intensive led by Ananya Gupta, one of India\'s most respected pregnancy yoga specialists. This program covers the complete spectrum of prenatal and postnatal yoga, equipping you to teach safely and confidently to pregnant women across all trimesters.',
                'curriculum'               => "Week 1: Foundations\n- Anatomy of pregnancy by trimester\n- Contraindications and modifications\n- Breathwork and pelvic floor for pregnancy\n- Building a supportive community environment\n\nWeek 2: Applied Teaching\n- Sequencing for each trimester\n- Postnatal recovery yoga\n- Birth preparation practices\n- Teaching practicum with pregnant women\n- Business of prenatal yoga",
                'format'                   => 'in_person',
                'hours'                    => 85,
                'duration_label'           => '2 weeks (14 days)',
                'price_in_person'          => 40000.00,
                'price_online'             => null,
                'installment_options'      => [
                    ['type' => '2 installments', 'deposit' => 20000, 'balance' => 20000, 'balance_due' => '14 days before start'],
                ],
                'capacity'                 => 12,
                'start_date'               => now()->addMonths(4)->startOfMonth()->toDateString(),
                'end_date'                 => now()->addMonths(4)->startOfMonth()->addDays(13)->toDateString(),
                'lead_instructor_id'       => $ananya?->id,
                'accreditations'           => ['RPYT Yoga Alliance', '85-Hour Specialty Training'],
                'is_accepting_applications' => true,
                'is_published'             => true,
                'daily_schedule_sample'    => [
                    '08:00' => 'Morning Practice (prenatal appropriate)',
                    '09:30' => 'Breakfast',
                    '10:00' => 'Anatomy & Physiology of Pregnancy',
                    '12:30' => 'Lunch',
                    '14:00' => 'Teaching Workshop / Practicum',
                    '17:00' => 'Discussion & Q&A',
                    '18:00' => 'Evening Practice',
                    '19:30' => 'Free Time',
                ],
                'accommodation_options' => [
                    ['type' => 'Shared room', 'description' => 'Comfortable twin-sharing in the ashram', 'price' => 8000],
                    ['type' => 'Private room', 'description' => 'Single occupancy ashram room', 'price' => 14000],
                ],
            ],
        ];

        foreach ($programs as $data) {
            TeacherTrainingProgram::firstOrCreate(
                ['slug' => $data['slug']],
                array_merge($data, ['uuid' => (string) Str::uuid()])
            );
        }

        $this->command->info('Created ' . count($programs) . ' teacher training programs.');
    }
}
