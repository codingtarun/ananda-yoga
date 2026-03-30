<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Lead;
use Illuminate\Database\Seeder;

class LeadSeeder extends Seeder
{
    public function run(): void
    {
        $leads = [
            ['name' => 'Sarah Mitchell',    'email' => 'sarah.mitchell@gmail.com',    'source' => 'contact_form',         'subject' => 'Question about class schedules', 'status' => 'contacted'],
            ['name' => 'Rajiv Menon',        'email' => 'rajiv.menon@yahoo.com',        'source' => 'brochure_download',    'subject' => null,                              'status' => 'new'],
            ['name' => 'Francesca Bianchi',  'email' => 'fbianchi@outlook.com',         'source' => 'retreat_notify',       'subject' => 'Notify me about next retreat',    'status' => 'contacted'],
            ['name' => 'Michael O\'Brien',   'email' => 'mobrien@hotmail.com',          'source' => 'exit_popup',           'subject' => null,                              'status' => 'new'],
            ['name' => 'Kavya Subramanian',  'email' => 'kavya.s@gmail.com',            'source' => 'newsletter',           'subject' => null,                              'status' => 'new'],
            ['name' => 'Tom Harrison',       'email' => 'tom.harrison@protonmail.com',  'source' => 'contact_form',         'subject' => 'YTT program inquiry',             'status' => 'converted'],
            ['name' => 'Ana Silva',          'email' => 'ana.silva.yoga@gmail.com',     'source' => 'brochure_download',    'subject' => null,                              'status' => 'contacted'],
            ['name' => 'Yuki Tanaka',        'email' => 'yuki.tanaka@gmail.com',        'source' => 'consultation_request','subject' => 'Private session inquiry',         'status' => 'converted'],
            ['name' => 'Pradeep Nair',       'email' => 'pradeep.nair.mumbai@gmail.com','source' => 'contact_form',         'subject' => 'Corporate wellness inquiry',      'status' => 'contacted'],
            ['name' => 'Isabella Fontana',   'email' => 'isabella.f@gmail.com',         'source' => 'retreat_notify',       'subject' => 'Notify me about Goa retreat',     'status' => 'new'],
            ['name' => 'David Kim',          'email' => 'david.kim.sf@gmail.com',       'source' => 'newsletter',           'subject' => null,                              'status' => 'new'],
            ['name' => 'Nadia Petrov',       'email' => 'nadia.petrov@mail.ru',         'source' => 'exit_popup',           'subject' => null,                              'status' => 'new'],
        ];

        foreach ($leads as $lead) {
            Lead::firstOrCreate(
                ['email' => $lead['email']],
                array_merge($lead, ['message' => fake()->paragraph(2)])
            );
        }
    }
}
