<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notices', function (Blueprint $table) {
            $table->string('pdf_name')->nullable()->after('link_label');
            $table->string('pdf_mime_type', 100)->nullable()->after('pdf_name');
            $table->unsignedBigInteger('pdf_size')->nullable()->after('pdf_mime_type');
            $table->longText('pdf_content')->nullable()->after('pdf_size');
        });
    }

    public function down(): void
    {
        Schema::table('notices', function (Blueprint $table) {
            $table->dropColumn([
                'pdf_name',
                'pdf_mime_type',
                'pdf_size',
                'pdf_content',
            ]);
        });
    }
};
