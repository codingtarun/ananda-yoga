<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Enums\ExperienceLevel;
use App\Models\User;
use App\Models\InstructorProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class InstructorSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin (founder)
        $admin = User::firstOrCreate(['email' => 'meera@anandayoga.in'], [
            'name'              => 'Meera Sharma',
            'phone'             => '+91-9876543210',
            'role'              => UserRole::Admin->value,
            'password'          => Hash::make('password'),
            'email_verified_at' => now(),
            'country'           => 'India',
            'city'              => 'Rishikesh',
            'experience_level'  => ExperienceLevel::Advanced->value,
            'is_active'         => true,
        ]);

        InstructorProfile::firstOrCreate(['user_id' => $admin->id], [
            'title'               => 'RYT-500, E-RYT-200',
            'bio'                 => 'Meera Sharma has been guiding students on their yoga journey for over 10 years, teaching from the foothills of the Himalayas in Rishikesh. Trained under some of India\'s most revered masters, she specializes in classical Hatha yoga, meditation, and yoga philosophy. Her approach combines the ancient wisdom of the Yoga Sutras with modern anatomical understanding, making traditional practices accessible to every body. Meera founded Ananda Yoga Studio in 2014 with a simple vision: to create a sanctuary where transformation happens—one breath, one pose, one moment at a time.',
            'teaching_philosophy' => 'Yoga is not about touching your toes—it\'s about what you learn on the way down. I teach from a place of deep respect for the tradition, believing that every student is their own greatest teacher. My role is simply to hold the space and offer the tools.',
            'specializations'     => ['hatha', 'meditation', 'yoga_philosophy', 'pranayama'],
            'certifications'      => ['RYT-500', 'E-RYT-200', 'Yoga Alliance India'],
            'years_experience'    => 10,
            'offers_private_sessions' => true,
            'private_session_rate'    => 3500.00,
            'sort_order'          => 1,
            'is_featured'         => true,
        ]);

        $instructors = [
            [
                'user' => [
                    'name'    => 'Arjun Nair',
                    'email'   => 'arjun@anandayoga.in',
                    'country' => 'India',
                    'city'    => 'Rishikesh',
                ],
                'profile' => [
                    'title'               => 'RYT-500',
                    'bio'                 => 'Arjun discovered Ashtanga yoga at 19 and never looked back. After completing his advanced teacher training under Sharath Jois in Mysore, he returned to Rishikesh to share the precision and intensity of this powerful practice. His classes are challenging, alignment-focused, and transformative. He believes that the physical practice is a doorway to understanding the mind.',
                    'teaching_philosophy' => 'Ashtanga is a moving meditation. Every movement synchronized with breath, every posture building toward stillness. I guide students to find their own edge—safely, progressively, and with deep awareness.',
                    'specializations'     => ['ashtanga', 'vinyasa'],
                    'certifications'      => ['RYT-500', 'Mysore KPJAYI Authorization'],
                    'years_experience'    => 7,
                    'private_session_rate' => 2500.00,
                    'sort_order'          => 2,
                    'is_featured'         => true,
                ],
            ],
            [
                'user' => [
                    'name'    => 'Priya Devi',
                    'email'   => 'priya@anandayoga.in',
                    'country' => 'India',
                    'city'    => 'Rishikesh',
                ],
                'profile' => [
                    'title'               => 'RYT-200, Sound Healer',
                    'bio'                 => 'Priya trained in Yin Yoga under Sarah Powers and Paul Grilley, and her classes are a tender invitation to slow down and soften. Alongside her yoga practice, she has studied sound healing with Tibetan singing bowls and integrates this into her restorative sessions. Her classes feel like a long exhale—the kind your nervous system has been waiting for.',
                    'teaching_philosophy' => 'In a world that glorifies doing more and moving faster, I offer the radical act of pausing. Yin yoga teaches us to be with discomfort without fighting it—a lesson that transforms our relationship with everything.',
                    'specializations'     => ['yin', 'restorative', 'sound_healing'],
                    'certifications'      => ['RYT-200', 'Yin Yoga Teacher Training', 'Tibetan Sound Healing Practitioner'],
                    'years_experience'    => 5,
                    'private_session_rate' => 2000.00,
                    'sort_order'          => 3,
                    'is_featured'         => true,
                ],
            ],
            [
                'user' => [
                    'name'    => 'Vikram Singh',
                    'email'   => 'vikram@anandayoga.in',
                    'country' => 'India',
                    'city'    => 'Rishikesh',
                ],
                'profile' => [
                    'title'               => 'RYT-200, ACE Certified',
                    'bio'                 => 'A former professional athlete, Vikram brings a sports-science perspective to yoga. His Power Yoga classes are high-energy, strength-building workouts that leave you sweating and smiling. Don\'t let the intensity fool you—there\'s always deep care for alignment and injury prevention in everything he teaches. He\'s converted hundreds of gym-goers into devoted yogis.',
                    'teaching_philosophy' => 'Strength and surrender are not opposites—they\'re partners. I build strong bodies so my students can go deeper into stillness. Every pose is an opportunity to find both.',
                    'specializations'     => ['power', 'vinyasa', 'fitness_yoga'],
                    'certifications'      => ['RYT-200', 'ACE Certified Personal Trainer', 'TRX Suspension Training'],
                    'years_experience'    => 8,
                    'private_session_rate' => 2500.00,
                    'sort_order'          => 4,
                    'is_featured'         => true,
                ],
            ],
            [
                'user' => [
                    'name'    => 'Ananya Gupta',
                    'email'   => 'ananya@anandayoga.in',
                    'country' => 'India',
                    'city'    => 'Rishikesh',
                ],
                'profile' => [
                    'title'               => 'RPYT, RCYT',
                    'bio'                 => 'Ananya is Ananda\'s resident specialist for prenatal, postnatal, and children\'s yoga. A mother of two herself, she understands firsthand the profound changes the body undergoes during pregnancy and early motherhood. Her prenatal classes are nurturing, informative, and deeply supportive, while her Kids Yoga classes are pure magic—full of storytelling, imagination, and laughter.',
                    'teaching_philosophy' => 'Every stage of life deserves its own yoga. For expectant mothers, yoga is a sacred ritual of connection with themselves and their babies. For children, it\'s pure play with purpose—building body awareness, confidence, and calm.',
                    'specializations'     => ['prenatal', 'kids', 'gentle', 'restorative'],
                    'certifications'      => ['RPYT (Registered Prenatal Yoga Teacher)', 'RCYT (Registered Children\'s Yoga Teacher)', 'RYT-200'],
                    'years_experience'    => 6,
                    'private_session_rate' => 2000.00,
                    'sort_order'          => 5,
                    'is_featured'         => true,
                ],
            ],
            [
                'user' => [
                    'name'    => 'Rohan Joshi',
                    'email'   => 'rohan@anandayoga.in',
                    'country' => 'India',
                    'city'    => 'Rishikesh',
                ],
                'profile' => [
                    'title'               => 'RYT-500, Kundalini Teacher',
                    'bio'                 => 'Rohan has spent 12 years exploring the deeper dimensions of yoga—pranayama, kriya, and Kundalini awakening. He trained under Yogi Bhajan\'s lineage and with Swami Niranjanananda at Bihar School of Yoga. His pranayama workshops have helped hundreds of students heal anxiety, improve respiratory health, and access states of deep meditation. His classes are intense, sacred, and unlike anything you\'ve experienced.',
                    'teaching_philosophy' => 'The breath is the bridge between body and mind, between the conscious and unconscious. When we learn to direct the breath, we learn to direct our life force itself.',
                    'specializations'     => ['pranayama', 'kundalini', 'kriya', 'meditation'],
                    'certifications'      => ['RYT-500', 'Kundalini Yoga Teacher (3HO)', 'Bihar Yoga Bharati Diploma'],
                    'years_experience'    => 12,
                    'private_session_rate' => 3000.00,
                    'sort_order'          => 6,
                    'is_featured'         => true,
                ],
            ],
            [
                'user' => [
                    'name'    => 'Lakshmi Iyer',
                    'email'   => 'lakshmi@anandayoga.in',
                    'country' => 'India',
                    'city'    => 'Rishikesh',
                ],
                'profile' => [
                    'title'               => 'RYT-500, Certified Yoga Therapist',
                    'bio'                 => 'Lakshmi studied Iyengar Yoga for 9 years, including intensive training at the Ramamani Iyengar Memorial Yoga Institute in Pune. Her therapeutic approach has helped students recover from back injuries, scoliosis, joint replacements, and chronic pain. Her classes are methodical, precise, and deeply healing. She is one of only a handful of certified Yoga Therapists (C-IAYT) in Uttarakhand.',
                    'teaching_philosophy' => 'Props are not crutches—they are precision instruments that allow every body to experience the full expression of a pose. Iyengar yoga is democratic: it belongs to everyone, regardless of flexibility or age.',
                    'specializations'     => ['iyengar', 'therapeutic', 'alignment'],
                    'certifications'      => ['RYT-500', 'Iyengar Yoga Introductory Level II', 'C-IAYT (Certified Yoga Therapist)'],
                    'years_experience'    => 9,
                    'private_session_rate' => 3500.00,
                    'sort_order'          => 7,
                    'is_featured'         => true,
                ],
            ],
            [
                'user' => [
                    'name'    => 'Devansh Kapoor',
                    'email'   => 'devansh@anandayoga.in',
                    'country' => 'India',
                    'city'    => 'Rishikesh',
                ],
                'profile' => [
                    'title'               => 'RYT-200',
                    'bio'                 => 'The youngest member of the Ananda faculty, Devansh brings infectious energy and innovation to his Vinyasa and handstand classes. He studied acrobatics and contemporary dance before finding yoga, and this movement background gives his teaching a uniquely dynamic quality. His handstand workshops are wildly popular—always sold out months in advance.',
                    'teaching_philosophy' => 'Yoga should be joyful. I want students to leave my class feeling like they just played for 90 minutes. Yes, we work hard. Yes, we fall. But we laugh, we grow, and we do it together.',
                    'specializations'     => ['vinyasa', 'handstands', 'inversions', 'arm_balances'],
                    'certifications'      => ['RYT-200', 'Acro Yoga Foundation Training'],
                    'years_experience'    => 4,
                    'private_session_rate' => 2000.00,
                    'sort_order'          => 8,
                    'is_featured'         => true,
                ],
            ],
        ];

        foreach ($instructors as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['user']['email']],
                array_merge($data['user'], [
                    'role'              => UserRole::Instructor->value,
                    'password'          => Hash::make('password'),
                    'email_verified_at' => now(),
                    'experience_level'  => ExperienceLevel::Advanced->value,
                    'is_active'         => true,
                ])
            );

            InstructorProfile::firstOrCreate(
                ['user_id' => $user->id],
                array_merge($data['profile'], ['offers_private_sessions' => true])
            );
        }
    }
}
