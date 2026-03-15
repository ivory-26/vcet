<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notices', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('body');
            $table->string('type', 50)->default('general'); // general, info, warning, urgent
            $table->string('link_url')->nullable();
            $table->string('link_label')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('deactivates_at')->nullable();
            $table->foreignId('added_by')->constrained('users')->cascadeOnDelete();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notices');
    }
};
