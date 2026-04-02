<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('testimonials');

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('role')->nullable();
            $table->text('text');
            $table->integer('rating')->nullable();
            $table->string('photo_name')->nullable();
            $table->string('photo_mime_type')->nullable();
            $table->integer('photo_size')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $driver = \Illuminate\Support\Facades\DB::connection()->getDriverName();
        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE testimonials ADD photo_content LONGBLOB');
        } elseif ($driver === 'pgsql') {
            DB::statement('ALTER TABLE testimonials ADD photo_content BYTEA');
        } else {
            DB::statement('ALTER TABLE testimonials ADD photo_content BLOB');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
