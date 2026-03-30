<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Enums\ExperienceLevel;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        // Indian students (40%)
        $indianNames = [
            'Priya Sharma', 'Rahul Kumar', 'Ananya Singh', 'Vikram Patel', 'Deepika Nair',
            'Kavita Reddy', 'Suresh Mehta', 'Pooja Agarwal', 'Manish Rao', 'Nisha Desai',
            'Amit Verma', 'Sunita Joshi', 'Rajesh Gupta', 'Meenakshi Pillai', 'Kartik Bose',
            'Divya Krishnan', 'Sanjay Thakur', 'Ritu Malhotra', 'Aakash Bajaj', 'Shreya Chopra',
            'Harish Soni', 'Lata Iyengar', 'Rajan Mishra', 'Gomathi Sundaram', 'Prakash Dubey',
            'Vandana Tiwari', 'Naresh Pandey', 'Sudha Rao', 'Girish Kapoor', 'Mala Kulkarni',
            'Vinay Shah', 'Rekha Mehrotra', 'Dinesh Chandra', 'Puja Srivastava', 'Hari Shankar',
            'Geeta Menon', 'Sushil Kumar', 'Bhavna Jain', 'Trivikram Reddy', 'Savita Hegde',
            'Ramesh Naik', 'Anita Pillai', 'Mohan Das', 'Lakshmi Devi', 'Sunil Patil',
            'Indira Swamy', 'Vijay Krishnamurthy', 'Sarla Agarwal', 'Pramod Kale', 'Chitra Nair',
            'Balakrishna Rao', 'Padmavathi Reddy', 'Ramakrishnan Venkat', 'Suma Nagaraj', 'Devendra Bhatt',
            'Kamla Devi', 'Satish Bhandari', 'Vinodini Patra', 'Chandrashekhar More', 'Malathi Subramaniam',
        ];

        $indianCities = ['Mumbai', 'Delhi', 'Bangalore', 'Chennai', 'Pune', 'Hyderabad', 'Kolkata', 'Ahmedabad', 'Jaipur', 'Rishikesh', 'Haridwar', 'Dehradun', 'Noida', 'Gurgaon'];

        // European students (30%)
        $europeanNames = [
            'Sophie Martin', 'Thomas Müller', 'Emma Dubois', 'James Fletcher', 'Anna Schmidt',
            'Luca Rossi', 'Charlotte Bernard', 'Felix Wagner', 'Isabelle Dupont', 'Oliver Johnson',
            'Marie Lefebvre', 'Max Bauer', 'Camille Petit', 'Leon Schneider', 'Lea Fischer',
            'Hugo Meyer', 'Chloe Laurent', 'Noah Weber', 'Emilie Simon', 'Finn Hoffmann',
            'Amelie Morel', 'Jonas Schulz', 'Louise Garcia', 'Elias Koch', 'Sarah Janssen',
            'Matteo Ferrari', 'Clara Müller', 'Sebastian Becker', 'Laura Zimmermann', 'Florian Maier',
            'Elena Rossi', 'David Huber', 'Mia Wolf', 'Patrick König', 'Hannah Braun',
            'Julian Ritter', 'Marta Kowalski', 'Stefan Novak', 'Karolina Wójcik', 'Piotr Wiśniewski',
        ];

        $europeanData = [
            ['country' => 'Germany',     'cities' => ['Berlin', 'Munich', 'Hamburg', 'Frankfurt', 'Cologne']],
            ['country' => 'France',      'cities' => ['Paris', 'Lyon', 'Marseille', 'Nice', 'Bordeaux']],
            ['country' => 'UK',          'cities' => ['London', 'Manchester', 'Edinburgh', 'Bristol', 'Leeds']],
            ['country' => 'Italy',       'cities' => ['Rome', 'Milan', 'Florence', 'Venice', 'Bologna']],
            ['country' => 'Netherlands', 'cities' => ['Amsterdam', 'Rotterdam', 'Utrecht', 'The Hague']],
            ['country' => 'Spain',       'cities' => ['Madrid', 'Barcelona', 'Seville', 'Valencia']],
            ['country' => 'Poland',      'cities' => ['Warsaw', 'Krakow', 'Wroclaw', 'Gdansk']],
        ];

        // American students (15%)
        $americanNames = [
            'Emily Johnson', 'Michael Smith', 'Ashley Williams', 'Christopher Brown', 'Jessica Davis',
            'Matthew Wilson', 'Amanda Taylor', 'Joshua Moore', 'Megan Anderson', 'Ryan Thomas',
            'Sarah Jackson', 'Daniel White', 'Lauren Harris', 'Kevin Martin', 'Kayla Thompson',
            'Brandon Garcia', 'Brittany Martinez', 'Justin Robinson', 'Rebecca Clark', 'Andrew Rodriguez',
        ];

        $americanCities = ['New York', 'Los Angeles', 'Chicago', 'San Francisco', 'Austin', 'Seattle', 'Denver', 'Miami', 'Portland', 'Boston'];

        // Australian/Other (15%)
        $australianNames = [
            'Olivia Wilson', 'Liam Thompson', 'Grace Anderson', 'Jack Robertson', 'Ava Mitchell',
            'Noah Campbell', 'Isabella Turner', 'Ethan Collins', 'Chloe Evans', 'William Stewart',
            'Natalie Hughes', 'Lucas Patterson', 'Zoe Morrison', 'Henry Bailey', 'Sophia Bell',
            'George Cooper', 'Lily Henderson', 'Samuel Price', 'Ruby Ward', 'Oscar Russell',
        ];

        $australianCities = ['Sydney', 'Melbourne', 'Brisbane', 'Perth', 'Adelaide', 'Gold Coast'];

        $allStudents = [];

        // 60 Indian students
        foreach (array_slice($indianNames, 0, 60) as $i => $name) {
            $city = $indianCities[array_rand($indianCities)];
            $allStudents[] = [
                'name'    => $name,
                'email'   => strtolower(str_replace(' ', '.', $name)) . $i . '@gmail.com',
                'country' => 'India',
                'city'    => $city,
            ];
        }

        // 45 European students
        foreach (array_slice($europeanNames, 0, 45) as $i => $name) {
            $data = $europeanData[array_rand($europeanData)];
            $allStudents[] = [
                'name'    => $name,
                'email'   => strtolower(str_replace(' ', '.', $name)) . $i . '@gmail.com',
                'country' => $data['country'],
                'city'    => $data['cities'][array_rand($data['cities'])],
            ];
        }

        // 25 American students
        foreach (array_slice($americanNames, 0, 25) as $i => $name) {
            $allStudents[] = [
                'name'    => $name,
                'email'   => strtolower(str_replace(' ', '.', $name)) . $i . '@gmail.com',
                'country' => 'United States',
                'city'    => $americanCities[array_rand($americanCities)],
            ];
        }

        // 20 Australian students
        foreach (array_slice($australianNames, 0, 20) as $i => $name) {
            $allStudents[] = [
                'name'    => $name,
                'email'   => strtolower(str_replace(' ', '.', $name)) . $i . '@example.com',
                'country' => 'Australia',
                'city'    => $australianCities[array_rand($australianCities)],
            ];
        }

        $experienceLevels = ExperienceLevel::cases();
        $goalOptions      = ['flexibility', 'stress_relief', 'strength', 'mindfulness', 'weight_loss', 'back_pain_relief', 'better_sleep', 'spiritual_growth'];
        $styleOptions     = ['hatha', 'vinyasa', 'yin', 'restorative', 'meditation', 'pranayama', 'power', 'ashtanga'];

        foreach ($allStudents as $student) {
            User::firstOrCreate(
                ['email' => $student['email']],
                [
                    'name'              => $student['name'],
                    'role'              => UserRole::Student->value,
                    'password'          => Hash::make('password'),
                    'email_verified_at' => now()->subDays(rand(1, 180)),
                    'country'           => $student['country'],
                    'city'              => $student['city'],
                    'phone'             => rand(0, 1) ? '+91' . rand(7000000000, 9999999999) : null,
                    'experience_level'  => $experienceLevels[array_rand($experienceLevels)]->value,
                    'goals'             => array_slice(shuffle_arr($goalOptions), 0, rand(1, 4)),
                    'preferred_styles'  => array_slice(shuffle_arr($styleOptions), 0, rand(1, 3)),
                    'is_active'         => true,
                ]
            );
        }

        $this->command->info('Created ' . count($allStudents) . ' students.');
    }
}

function shuffle_arr(array $arr): array
{
    shuffle($arr);
    return $arr;
}
