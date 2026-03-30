<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\CorporateInquiry;
use Illuminate\Database\Seeder;

class CorporateInquirySeeder extends Seeder
{
    public function run(): void
    {
        $inquiries = [
            ['company_name' => 'Infosys Limited',          'contact_person' => 'Ritu Kapoor',       'email' => 'ritu.kapoor@infosys.com',         'phone' => '+91-80-4116-8000', 'team_size' => 120, 'preferred_package' => 'standard',  'preferred_format' => 'online',   'status' => 'proposal_sent',  'message' => 'We are interested in a weekly online yoga program for our Bangalore development team. Looking for something that works for remote employees.'],
            ['company_name' => 'HDFC Bank',                'contact_person' => 'Suresh Patel',      'email' => 'suresh.patel@hdfcbank.com',        'phone' => '+91-22-6652-1000', 'team_size' => 80,  'preferred_package' => 'premium',   'preferred_format' => 'on_site',  'status' => 'won',            'message' => 'We run a quarterly wellness initiative and would like to include yoga as a regular component for our Mumbai head office team.'],
            ['company_name' => 'Tata Consultancy Services','contact_person' => 'Madhuri Singh',     'email' => 'madhuri.singh@tcs.com',            'phone' => '+91-22-6778-9595', 'team_size' => 250, 'preferred_package' => 'premium',   'preferred_format' => 'hybrid',   'status' => 'in_discussion',  'message' => 'TCS is exploring a company-wide wellness program across multiple offices. We need a scalable solution.'],
            ['company_name' => 'Wipro Technologies',       'contact_person' => 'Anjali Mehta',      'email' => 'anjali.mehta@wipro.com',           'phone' => '+91-80-2844-0011', 'team_size' => 60,  'preferred_package' => 'starter',   'preferred_format' => 'online',   'status' => 'new',            'message' => 'Our HR team is looking for a pilot wellness program for our tech team. Budget is limited so we are starting small.'],
            ['company_name' => 'Flipkart',                 'contact_person' => 'Karan Verma',       'email' => 'karan.verma@flipkart.com',         'phone' => '+91-80-4960-9600', 'team_size' => 40,  'preferred_package' => 'standard',  'preferred_format' => 'online',   'status' => 'contacted',      'message' => 'We want to introduce weekly yoga/mindfulness sessions as part of our employee benefits package.'],
            ['company_name' => 'Reliance Industries',      'contact_person' => 'Pooja Sharma',      'email' => 'pooja.sharma@ril.com',             'phone' => '+91-22-3555-5000', 'team_size' => 180, 'preferred_package' => 'premium',   'preferred_format' => 'on_site',  'status' => 'lost',           'message' => 'Exploring corporate wellness options for our Mumbai headquarters.'],
            ['company_name' => 'Ola Electric',             'contact_person' => 'Dev Krishnan',      'email' => 'dev.krishnan@olaelectric.com',     'phone' => '+91-80-6920-6920', 'team_size' => 35,  'preferred_package' => 'starter',   'preferred_format' => 'online',   'status' => 'new',            'message' => 'Fast-growing startup looking for affordable wellness solutions for our engineering team.'],
            ['company_name' => 'Accenture India',          'contact_person' => 'Neha Gupta',        'email' => 'neha.gupta@accenture.com',         'phone' => '+91-80-4989-8000', 'team_size' => 500, 'preferred_package' => 'premium',   'preferred_format' => 'hybrid',   'status' => 'in_discussion',  'message' => 'We are planning a major wellness initiative across our India offices. Looking for a scalable yoga program provider.'],
            ['company_name' => 'Myntra',                   'contact_person' => 'Arun Joshi',        'email' => 'arun.joshi@myntra.com',            'phone' => '+91-80-6793-7000', 'team_size' => 55,  'preferred_package' => 'standard',  'preferred_format' => 'hybrid',   'status' => 'proposal_sent',  'message' => 'Interested in a mix of on-site and online yoga sessions for our Bangalore office.'],
            ['company_name' => 'PayTM',                    'contact_person' => 'Priya Malhotra',    'email' => 'priya.malhotra@paytm.com',         'phone' => '+91-120-3888-888', 'team_size' => 90,  'preferred_package' => 'standard',  'preferred_format' => 'online',   'status' => 'contacted',      'message' => 'Our wellbeing committee is evaluating options for a corporate yoga program for our Noida and Bangalore teams.'],
        ];

        foreach ($inquiries as $inquiry) {
            CorporateInquiry::firstOrCreate(
                ['email' => $inquiry['email']],
                $inquiry
            );
        }

        $this->command->info('Created ' . count($inquiries) . ' corporate inquiries.');
    }
}
