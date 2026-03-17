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
        Schema::table('events', function (Blueprint $table) {
            // Drop old disk-path columns
            $table->dropColumn(['image', 'attachment']);

            // Image stored in DB (gzip-compressed, base64-encoded)
            $table->string('image_name')->nullable()->after('venue');
            $table->string('image_mime_type')->nullable()->after('image_name');
            $table->unsignedInteger('image_size')->nullable()->after('image_mime_type');
            $table->longText('image_content')->nullable()->after('image_size');

            // PDF attachment stored in DB (gzip-compressed, base64-encoded)
            $table->string('pdf_name')->nullable()->after('image_content');
            $table->string('pdf_mime_type')->nullable()->after('pdf_name');
            $table->unsignedInteger('pdf_size')->nullable()->after('pdf_mime_type');
            $table->longText('pdf_content')->nullable()->after('pdf_size');

            // External link
            $table->string('external_link')->nullable()->after('pdf_content');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn([
                'image_name', 'image_mime_type', 'image_size', 'image_content',
                'pdf_name', 'pdf_mime_type', 'pdf_size', 'pdf_content',
                'external_link',
            ]);

            $table->string('image')->nullable();
            $table->string('attachment')->nullable();
        });
    }
};
