<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('explore_us_items', function (Blueprint $table) {
            $table->id();
            $table->string('identifier')->unique(); // 'video', 'erp', 'convocation'
            $table->string('title');
            $table->string('icon')->nullable(); // lucid react icon name e.g., 'PlayCircle'
            $table->string('url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('explore_us_items');
    }
};
