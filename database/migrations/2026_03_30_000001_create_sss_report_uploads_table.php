<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sss_report_uploads', function (Blueprint $table): void {
            $table->id();
            $table->string('title', 255);
            $table->string('pdf_name');
            $table->string('pdf_mime_type', 100)->nullable();
            $table->unsignedBigInteger('pdf_size')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sss_report_uploads');
    }
};

