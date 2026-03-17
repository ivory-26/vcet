<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('placement_year_stats', function (Blueprint $table) {
            $table->unique('year');
        });
    }

    public function down(): void
    {
        Schema::table('placement_year_stats', function (Blueprint $table) {
            $table->dropUnique(['year']);
        });
    }
};
