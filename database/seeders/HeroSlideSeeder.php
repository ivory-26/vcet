<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class HeroSlideSeeder extends Seeder
{
    /**
     * These two hero slides are fixed defaults and should always be present.
     *
     * @var array<int, array{file_name: string, title: string, subtitle: string, button_text: string, button_link: string, sort_order: int}>
     */
    private const FIXED_HERO_SLIDES = [
        [
            'file_name' => 'Main Page/Banner/Bruse_Banner.png',
            'title' => 'Bruse Banner',
            'subtitle' => 'Highlighting key VCET announcements and opportunities.',
            'button_text' => 'Explore',
            'button_link' => '/about-us',
            'sort_order' => 1,
        ],
        [
            'file_name' => 'Main Page/Banner/Yearly_banner.png',
            'title' => 'Yearly Banner',
            'subtitle' => 'Year-round achievements, events, and campus highlights.',
            'button_text' => 'View Details',
            'button_link' => '/events',
            'sort_order' => 2,
        ],
    ];

    public function run(): void
    {
        $allowedImageNames = collect(self::FIXED_HERO_SLIDES)
            ->map(static fn (array $slide): string => $slide['file_name'])
            ->all();

        HeroSlide::query()
            ->where('is_fixed', true)
            ->whereNotIn('image_name', $allowedImageNames)
            ->delete();

        foreach (self::FIXED_HERO_SLIDES as $slide) {
            $fullImagePath = public_path('images'.DIRECTORY_SEPARATOR.$slide['file_name']);
            if (! File::exists($fullImagePath)) {
                continue;
            }

            HeroSlide::query()->updateOrCreate(
                ['image_name' => $slide['file_name']],
                [
                    'title' => $slide['title'],
                    'subtitle' => $slide['subtitle'],
                    'image_name' => $slide['file_name'],
                    'image_mime_type' => File::mimeType($fullImagePath) ?: null,
                    'image_size' => File::size($fullImagePath) ?: null,
                    'button_text' => $slide['button_text'],
                    'button_link' => $slide['button_link'],
                    'sort_order' => $slide['sort_order'],
                    'is_active' => true,
                    'is_fixed' => true,
                ],
            );
        }
    }
}
