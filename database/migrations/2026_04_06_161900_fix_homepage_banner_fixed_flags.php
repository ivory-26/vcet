<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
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

        DB::table('homepage_banners')
            ->where('is_fixed', true)
            ->whereNotIn('image_name', [
                'home/highest-package-banner.jpg',
                'home/aicte-pamphlet-banner.jpg',
            ])
            ->update(['is_fixed' => false]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // no-op
    }
};

