<?php

use App\Models\HomepageBanner;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('homepage_banners')) {
            return;
        }

        $fixedBanners = [
            [
                'image_name' => 'Main Page/Packages/HIGEST_Package_banner.jpg',
                'title' => 'Highest Package',
                'description' => 'Celebrate top placements and student success stories.',
                'sort_order' => 1,
            ],
            [
                'image_name' => 'Main Page/Packages/AICTE-Pamphlet_page-0001.jpg',
                'title' => 'AICTE Pamphlet',
                'description' => 'Latest admission and program highlights.',
                'sort_order' => 2,
            ],
        ];

        foreach ($fixedBanners as $banner) {
            $relativePath = str_replace('/', DIRECTORY_SEPARATOR, $banner['image_name']);
            $filePath = public_path('images'.DIRECTORY_SEPARATOR.$relativePath);

            if (! File::exists($filePath)) {
                continue;
            }

            HomepageBanner::query()->updateOrCreate(
                [
                    'sort_order' => $banner['sort_order'],
                    'is_fixed' => true,
                ],
                [
                    'title' => $banner['title'],
                    'description' => $banner['description'],
                    'image_name' => $banner['image_name'],
                    'image_mime_type' => File::mimeType($filePath) ?: null,
                    'image_size' => File::size($filePath) ?: null,
                    'is_active' => true,
                ]
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // no-op: keep current homepage banners unchanged on rollback.
    }
};
