<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('faculty', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('id');
        });

        // Generate slugs for existing records
        $faculties = DB::table('faculty')->get();
        foreach ($faculties as $faculty) {
            if ($faculty->basicInfo) {
                $info = json_decode($faculty->basicInfo, true);
                if (isset($info['fullName'])) {
                    $slug = Str::slug($info['fullName']);
                    
                    // Make slug unique
                    $count = DB::table('faculty')->where('slug', 'like', $slug . '%')->count();
                    $finalSlug = $count > 0 ? "{$slug}-{$count}" : $slug;
                    
                    DB::table('faculty')->where('id', $faculty->id)->update(['slug' => $finalSlug]);
                }
            }
        }

        // Now make it unique
        Schema::table('faculty', function (Blueprint $table) {
            $table->unique('slug');
        });
    }

    public function down(): void
    {
        Schema::table('faculty', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};
