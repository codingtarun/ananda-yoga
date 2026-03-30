<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $meera  = User::where('email', 'meera@anandayoga.in')->first();
        $arjun  = User::where('email', 'arjun@anandayoga.in')->first();
        $priya  = User::where('email', 'priya@anandayoga.in')->first();
        $vikram = User::where('email', 'vikram@anandayoga.in')->first();
        $ananya = User::where('email', 'ananya@anandayoga.in')->first();

        $testimonials = [
            // Regular class testimonials
            [
                'name'         => 'Sophie Martin',
                'location'     => 'Lyon, France',
                'occupation'   => 'Marketing Manager',
                'content'      => "I came to Ananda Yoga during a particularly stressful period in my life. Meera's Hatha classes were unlike anything I'd experienced — patient, deeply knowledgeable, and full of warmth. After 6 months of practicing online, I booked a flight to Rishikesh to attend in person. That decision changed my life. I've now completed my 200-hour YTT here.",
                'program_type' => 'regular',
                'rating'       => 5,
                'instructor_id' => $meera?->id,
                'is_featured'  => true,
                'sort_order'   => 1,
            ],
            [
                'name'         => 'James Fletcher',
                'location'     => 'London, UK',
                'occupation'   => 'Software Engineer',
                'content'      => "I was deeply skeptical about yoga. A colleague dragged me to a Vikram Power Yoga class and I couldn't walk properly for three days. Two years later, I practice six days a week and I've never been stronger or more mentally clear. Vikram's approach is brilliant — scientifically informed, never dogmatic, and genuinely empowering.",
                'program_type' => 'regular',
                'rating'       => 5,
                'instructor_id' => $vikram?->id,
                'is_featured'  => true,
                'sort_order'   => 2,
            ],
            [
                'name'         => 'Priya Krishnamurthy',
                'location'     => 'Bangalore, India',
                'occupation'   => 'HR Director',
                'content'      => "Priya Devi's Yin classes are genuinely therapeutic. I had chronic hip tightness for 8 years from sitting at a desk. After just 3 months of weekly Yin sessions, the pain has reduced by 80%. More importantly, the stillness of Yin taught me how to stop fighting everything in my life. That's the real yoga.",
                'program_type' => 'regular',
                'rating'       => 5,
                'instructor_id' => $priya?->id,
                'is_featured'  => true,
                'sort_order'   => 3,
            ],
            [
                'name'         => 'Emma Dubois',
                'location'     => 'Paris, France',
                'occupation'   => 'Architect',
                'content'      => "The online subscription is extraordinary value. I access Ananda Yoga from Paris at 6am, following Meera's classes live or through the on-demand library. The teaching is world-class — I've tried many online platforms and nothing compares. It feels like having a private teacher in your living room.",
                'program_type' => 'online',
                'rating'       => 5,
                'instructor_id' => $meera?->id,
                'is_featured'  => true,
                'sort_order'   => 4,
            ],

            // Retreat testimonials
            [
                'name'         => 'Thomas Müller',
                'location'     => 'Berlin, Germany',
                'occupation'   => 'Entrepreneur',
                'content'      => "The 7-day Himalayan retreat was the most impactful week of my life. I arrived burned out and left feeling genuinely renewed. The combination of Meera's teaching, the location on the Ganges, the Ayurvedic food, and the community of practitioners created something magical. I've already booked next year.",
                'program_type' => 'retreat',
                'rating'       => 5,
                'instructor_id' => $meera?->id,
                'is_featured'  => true,
                'sort_order'   => 5,
            ],
            [
                'name'         => 'Olivia Wilson',
                'location'     => 'Melbourne, Australia',
                'occupation'   => 'Nurse',
                'content'      => "I'd never done a retreat before and was nervous about committing to a week. Within an hour of arriving, I knew it was exactly right. The Rishikesh retreat is perfectly organized — enough structure to feel held, enough free time to integrate. Meera and the team are exceptional humans.",
                'program_type' => 'retreat',
                'rating'       => 5,
                'instructor_id' => $meera?->id,
                'is_featured'  => false,
                'sort_order'   => 6,
            ],

            // YTT testimonials
            [
                'name'         => 'Charlotte Bernard',
                'location'     => 'Nice, France',
                'occupation'   => 'Former Teacher',
                'content'      => "The 200-Hour YTT at Ananda is rigorous, thorough, and deeply transformative. Meera is an exceptional teacher trainer — she transmits not just technique but the spirit of yoga. I graduated 8 months ago and have been teaching full-time since then. This training gave me everything I needed.",
                'program_type' => 'ytt',
                'rating'       => 5,
                'instructor_id' => $meera?->id,
                'is_featured'  => true,
                'sort_order'   => 7,
            ],
            [
                'name'         => 'Natalie Hughes',
                'location'     => 'Sydney, Australia',
                'occupation'   => 'Yoga Teacher',
                'content'      => "I've completed teacher trainings in Bali and Costa Rica before coming to Ananda. This was by far the most comprehensive and authentic. The Rishikesh location, the lineage, and Meera's depth of knowledge are irreplaceable. My students have noticed a fundamental shift in how I teach since completing this program.",
                'program_type' => 'ytt',
                'rating'       => 5,
                'instructor_id' => $meera?->id,
                'is_featured'  => false,
                'sort_order'   => 8,
            ],

            // Prenatal testimonials
            [
                'name'         => 'Deepika Patel',
                'location'     => 'Mumbai, India',
                'occupation'   => 'Software Architect',
                'content'      => "Ananya's prenatal classes were a gift during my pregnancy. Her knowledge of what's safe and what's not was reassuring, and the community of expectant mothers in class was deeply supportive. My delivery was calmer than I expected — I credit the breathwork we practiced throughout. Highly, highly recommend.",
                'program_type' => 'regular',
                'rating'       => 5,
                'instructor_id' => $ananya?->id,
                'is_featured'  => false,
                'sort_order'   => 9,
            ],

            // Private session testimonials
            [
                'name'         => 'Rajan Mishra',
                'location'     => 'Delhi, India',
                'occupation'   => 'Company Director',
                'content'      => "I had Lakshmi as my private therapeutic yoga teacher for 3 months after a herniated disc surgery. Her Iyengar-based approach was exactly what I needed — methodical, safe, and deeply healing. I can now practice fully again without pain. She's a genuine healer.",
                'program_type' => 'private',
                'rating'       => 5,
                'instructor_id' => null,
                'is_featured'  => false,
                'sort_order'   => 10,
            ],

            // More varied testimonials
            [
                'name'         => 'Mia Wolf',
                'location'     => 'Hamburg, Germany',
                'occupation'   => 'Graphic Designer',
                'content'      => "Rohan's Pranayama workshops changed my relationship with anxiety entirely. I'd struggled with panic attacks for years. Learning to consciously work with my breath gave me a tool that I now use every single day. This isn't just yoga — it's life-changing medicine.",
                'program_type' => 'regular',
                'rating'       => 5,
                'instructor_id' => null,
                'is_featured'  => false,
                'sort_order'   => 11,
            ],
            [
                'name'         => 'Liam Thompson',
                'location'     => 'Brisbane, Australia',
                'occupation'   => 'Personal Trainer',
                'content'      => "As a PT, I was skeptical about yoga 'for fitness'. Then I tried Arjun's Ashtanga Mysore class and realized how much I'd been missing. The strength, the focus, the consistency — it's the hardest workout I've ever done. My clients now all do yoga.",
                'program_type' => 'regular',
                'rating'       => 5,
                'instructor_id' => $arjun?->id,
                'is_featured'  => false,
                'sort_order'   => 12,
            ],
            [
                'name'         => 'Ananya Kapoor',
                'location'     => 'Pune, India',
                'occupation'   => 'Psychologist',
                'content'      => "As a mental health professional, I was curious about yoga's psychological benefits. Meera's integration of philosophy and practice makes every class an education. The effects on my personal mental clarity have been profound. I now recommend yoga — specifically Ananda Yoga — to many of my clients.",
                'program_type' => 'online',
                'rating'       => 5,
                'instructor_id' => $meera?->id,
                'is_featured'  => false,
                'sort_order'   => 13,
            ],
            [
                'name'         => 'Grace Anderson',
                'location'     => 'Perth, Australia',
                'occupation'   => 'Teacher',
                'content'      => "The 5-day Dharamshala retreat with Priya was everything I needed and more. The mountain setting is breathtaking, the Yin practice was perfectly calibrated, and the sound baths in the evening were transcendent. I left a different person. My nervous system has been calmer ever since.",
                'program_type' => 'retreat',
                'rating'       => 5,
                'instructor_id' => $priya?->id,
                'is_featured'  => false,
                'sort_order'   => 14,
            ],
        ];

        foreach ($testimonials as $data) {
            Testimonial::firstOrCreate(
                ['name' => $data['name'], 'program_type' => $data['program_type']],
                array_merge($data, ['is_published' => true])
            );
        }

        $this->command->info('Created ' . count($testimonials) . ' testimonials.');
    }
}
