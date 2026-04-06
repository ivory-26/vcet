<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('hero_slides', 'is_fixed')) {
            Schema::table('hero_slides', function (Blueprint $table): void {
                $table->boolean('is_fixed')->default(false)->after('is_active');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('hero_slides', 'is_fixed')) {
            Schema::table('hero_slides', function (Blueprint $table): void {
                $table->dropColumn('is_fixed');
            });
        }
    }
};
