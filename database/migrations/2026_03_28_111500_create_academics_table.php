<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academics', function (Blueprint $table) {
            $table->id();
            $table->json('program_booklets')->nullable();
            $table->json('academic_calendars')->nullable();
            $table->timestamps();
        });

        // Seed with empty record so there's always one row to update
        DB::table('academics')->insert([
            'program_booklets' => json_encode([]),
            'academic_calendars' => json_encode([]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('academics');
    }
};
