<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faculty', function (Blueprint $table) {
            $table->id();
            $table->string('profile_image')->nullable();
            $table->json('basicInfo')->nullable();
            $table->json('qualifications')->nullable();
            $table->json('experience')->nullable();
            $table->json('academic')->nullable();
            $table->json('publications')->nullable();
            $table->json('rolesAndAwards')->nullable();
            $table->json('onlineLinks')->nullable();
            $table->json('memberships')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faculty');
    }
};
