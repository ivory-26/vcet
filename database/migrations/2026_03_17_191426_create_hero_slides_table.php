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
        // Drop first in case a previous run partially failed on non-transactional DBs
        Schema::dropIfExists('hero_slides');

        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('subtitle')->nullable();
            $table->string('image_name')->nullable();
            $table->string('image_mime_type')->nullable();
            $table->integer('image_size')->nullable();
            $table->string('button_text')->nullable();
            $table->string('button_link')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_fixed')->default(false);
            $table->timestamps();
        });

        $driver = \Illuminate\Support\Facades\DB::connection()->getDriverName();
        if ($driver === 'mysql') {
            \Illuminate\Support\Facades\DB::statement('ALTER TABLE hero_slides ADD image_content LONGBLOB');
        } elseif ($driver === 'pgsql') {
            \Illuminate\Support\Facades\DB::statement('ALTER TABLE hero_slides ADD image_content BYTEA');
        } else {
            \Illuminate\Support\Facades\DB::statement('ALTER TABLE hero_slides ADD image_content BLOB');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hero_slides');
    }
};
