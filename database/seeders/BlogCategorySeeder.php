<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\BlogCategory;
use Illuminate\Database\Seeder;

class BlogCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Yoga Practice',       'slug' => 'yoga-practice',       'color_code' => '#7D8B6A', 'sort_order' => 1],
            ['name' => 'Wellness & Ayurveda', 'slug' => 'wellness-ayurveda',   'color_code' => '#C9A96E', 'sort_order' => 2],
            ['name' => 'Beginner Guides',     'slug' => 'beginner-guides',     'color_code' => '#87BEAC', 'sort_order' => 3],
            ['name' => 'Pose Tutorials',      'slug' => 'pose-tutorials',      'color_code' => '#C67A54', 'sort_order' => 4],
            ['name' => 'Yoga Philosophy',     'slug' => 'yoga-philosophy',     'color_code' => '#9B8DB4', 'sort_order' => 5],
            ['name' => 'Student Stories',     'slug' => 'student-stories',     'color_code' => '#E8A5B0', 'sort_order' => 6],
            ['name' => 'Studio News',         'slug' => 'studio-news',         'color_code' => '#4A90D9', 'sort_order' => 7],
        ];

        foreach ($categories as $category) {
            BlogCategory::firstOrCreate(
                ['slug' => $category['slug']],
                array_merge($category, ['is_active' => true])
            );
        }
    }
}
