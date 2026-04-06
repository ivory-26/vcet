<?php

namespace Database\Seeders;

use App\Models\HomepageBanner;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class HomepageBannerSeeder extends Seeder
{
    /**
     * Only these two banners must be permanently seeded.
     *
     * @var array<int, array{file_name: string, title: string, description: string, sort_order: int}>
     */
    private const FIXED_BANNERS = [
        [
            'file_name' => 'highest-package-banner.jpg',
            'title' => 'Highest Package',
            'description' => 'Celebrate top placements and student success stories.',
            'sort_order' => 1,
        ],
        [
            'file_name' => 'aicte-pamphlet-banner.jpg',
            'title' => 'AICTE Pamphlet',
            'description' => 'Latest admission and program highlights.',
            'sort_order' => 2,
        ],
    ];

    public function run(): void
    {
        $directory = public_path('images/home');

        if (! File::isDirectory($directory)) {
            return;
        }

        $allowedPaths = collect(self::FIXED_BANNERS)
            ->map(static fn (array $banner): string => 'home/'.$banner['file_name'])
            ->all();

        HomepageBanner::query()
            ->where('is_fixed', true)
            ->whereNotIn('image_name', $allowedPaths)
            ->delete();

        foreach (self::FIXED_BANNERS as $banner) {
            $filePath = $directory.DIRECTORY_SEPARATOR.$banner['file_name'];

            if (! File::exists($filePath)) {
                continue;
            }

            HomepageBanner::query()->updateOrCreate([
                'image_name' => 'home/'.$banner['file_name'],
            ], [
                'title' => $banner['title'],
                'description' => $banner['description'],
                'image_mime_type' => File::mimeType($filePath) ?: null,
                'image_size' => File::size($filePath) ?: null,
                'sort_order' => $banner['sort_order'],
                'is_active' => true,
                'is_fixed' => true,
            ]);
        }
    }
}
