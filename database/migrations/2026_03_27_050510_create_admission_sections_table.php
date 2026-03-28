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
        Schema::create('admission_sections', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('navigation_title', 120);
            $table->string('title', 120);
            $table->string('summary')->nullable();
            $table->text('description')->nullable();
            $table->string('section_type', 40)->default('document_list');
            $table->boolean('has_dropdown')->default(false);
            $table->string('dropdown_key', 100)->nullable();
            $table->json('content')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admission_sections');
    }
};
