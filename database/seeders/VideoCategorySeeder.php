<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\VideoCategory;
use Illuminate\Database\Seeder;

class VideoCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Yoga Classes',       'slug' => 'yoga-classes',      'description' => 'Full-length practice sessions by style and level', 'icon' => 'play-circle',  'color_code' => '#7D8B6A', 'sort_order' => 1],
            ['name' => 'Meditation',          'slug' => 'meditation',        'description' => 'Guided meditations from 5 to 30 minutes',          'icon' => 'moon',         'color_code' => '#9B8DB4', 'sort_order' => 2],
            ['name' => 'Pranayama',           'slug' => 'pranayama',         'description' => 'Breathing technique tutorials and practices',       'icon' => 'wind',         'color_code' => '#87BEAC', 'sort_order' => 3],
            ['name' => 'Workshops',           'slug' => 'workshops',         'description' => 'Recorded workshop sessions and masterclasses',      'icon' => 'academic-cap', 'color_code' => '#C67A54', 'sort_order' => 4],
            ['name' => 'Tutorials',           'slug' => 'tutorials',         'description' => 'Pose breakdowns, alignment tips, and prop usage',   'icon' => 'book-open',    'color_code' => '#C9A96E', 'sort_order' => 5],
            ['name' => 'Talks & Philosophy',  'slug' => 'talks-philosophy',  'description' => 'Yoga philosophy, Ayurveda, and wellness lectures',  'icon' => 'chat-bubble',  'color_code' => '#4A90D9', 'sort_order' => 6],
            ['name' => 'Challenges',          'slug' => 'challenges',        'description' => '7-day, 21-day, and 30-day structured programs',     'icon' => 'fire',         'color_code' => '#D47B5A', 'sort_order' => 7],
        ];

        foreach ($categories as $category) {
            VideoCategory::firstOrCreate(
                ['slug' => $category['slug']],
                array_merge($category, ['is_active' => true])
            );
        }
    }
}
