<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            // Phase 1 — Foundation data (no FKs to other new tables)
            BlogCategorySeeder::class,
            VideoCategorySeeder::class,
            MembershipPlanSeeder::class,

            // Phase 2 — Instructors & admin users
            InstructorSeeder::class,

            // Phase 3 — Class structure
            ClassTypeSeeder::class,
            ClassScheduleSeeder::class,
            ClassInstanceSeeder::class,

            // Phase 4 — Students & memberships
            StudentSeeder::class,
            MembershipSeeder::class,
            BookingSeeder::class,

            // Phase 5 — Content
            VideoSeeder::class,
            BlogPostSeeder::class,

            // Phase 6 — Events & Programs
            RetreatSeeder::class,
            WorkshopSeeder::class,
            TeacherTrainingSeeder::class,

            // Phase 7 — Social proof
            TestimonialSeeder::class,

            // Phase 8 — Leads & inquiries
            LeadSeeder::class,
            CorporateInquirySeeder::class,
        ]);
    }
}
