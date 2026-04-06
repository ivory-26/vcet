<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    public function run(): void
    {
        $slides = [
            [
                'title' => 'Highest Package',
                'subtitle' => 'Celebrate top placements and student success stories.',
                'image_name' => 'home/highest-package-banner.jpg',
                'button_text' => 'Explore Placements',
                'button_link' => '/placement',
                'sort_order' => 1,
                'is_active' => true,
                'is_fixed' => true,
            ],
            [
                'title' => 'AICTE Pamphlet',
                'subtitle' => 'Latest admission and program highlights.',
                'image_name' => 'home/aicte-pamphlet-banner.jpg',
                'button_text' => 'Admissions',
                'button_link' => '/admissions',
                'sort_order' => 2,
                'is_active' => true,
                'is_fixed' => true,
            ],
        ];

        foreach ($slides as $slide) {
            HeroSlide::query()->updateOrCreate(
                ['sort_order' => $slide['sort_order']],
                $slide,
            );
        }
    }
}
