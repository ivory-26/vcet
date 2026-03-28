<?php

use App\Models\AdmissionSection;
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
        Schema::create('admission_items', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(AdmissionSection::class)
                ->constrained()
                ->cascadeOnDelete();
            $table->string('item_type', 40);
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->text('description')->nullable();
            $table->string('category', 100)->nullable();
            $table->string('academic_year', 20)->nullable();
            $table->string('badge', 50)->nullable();
            $table->string('tag', 100)->nullable();
            $table->string('group_key', 100)->nullable();
            $table->string('group_label', 100)->nullable();
            $table->unsignedInteger('intake')->nullable();
            $table->json('metadata')->nullable();
            $table->string('external_url', 2048)->nullable();
            $table->string('image_name')->nullable();
            $table->string('image_mime_type', 100)->nullable();
            $table->unsignedBigInteger('image_size')->nullable();
            $table->longText('image_content')->nullable();
            $table->string('pdf_name')->nullable();
            $table->string('pdf_mime_type', 100)->nullable();
            $table->unsignedBigInteger('pdf_size')->nullable();
            $table->longText('pdf_content')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['admission_section_id', 'sort_order']);
            $table->index(['item_type', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admission_items');
    }
};
