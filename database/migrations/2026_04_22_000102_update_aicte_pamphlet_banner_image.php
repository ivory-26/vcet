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

        $imageName = 'about/aicte-pamphlet-banner.jpg';
        $filePath = public_path('images'.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $imageName));

        if (! File::exists($filePath)) {
            return;
        }

        HomepageBanner::query()->updateOrCreate(
            [
                'sort_order' => 2,
                'is_fixed' => true,
            ],
            [
                'title' => 'AICTE Pamphlet',
                'description' => 'Latest admission and program highlights.',
                'image_name' => $imageName,
                'image_mime_type' => File::mimeType($filePath) ?: null,
                'image_size' => File::size($filePath) ?: null,
                'is_active' => true,
            ]
        );

        HomepageBanner::query()
            ->where('is_fixed', true)
            ->where('title', 'AICTE Pamphlet')
            ->where('sort_order', '!=', 2)
            ->update([
                'image_name' => $imageName,
                'image_mime_type' => File::mimeType($filePath) ?: null,
                'image_size' => File::size($filePath) ?: null,
                'is_active' => true,
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // no-op: keep current homepage banners unchanged on rollback.
    }
};
