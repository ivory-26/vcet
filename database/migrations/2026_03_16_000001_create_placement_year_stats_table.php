<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('placement_year_stats', function (Blueprint $table) {
            $table->id();
            $table->string('year', 20);          // e.g. "2025-26"
            $table->unsignedInteger('count');     // total students placed
            $table->boolean('is_covid')->default(false);
            $table->boolean('is_ongoing')->default(false);
            $table->unsignedInteger('sort_order')->default(0); // controls chart bar order
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('placement_year_stats');
    }
};
