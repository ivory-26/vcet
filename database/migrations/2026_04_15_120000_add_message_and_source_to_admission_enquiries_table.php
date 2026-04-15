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
        Schema::table('admission_enquiries', function (Blueprint $table) {
            $table->text('message')->nullable()->after('specialization');
            $table->string('source', 40)->default('general')->after('message')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admission_enquiries', function (Blueprint $table) {
            $table->dropColumn(['message', 'source']);
        });
    }
};
