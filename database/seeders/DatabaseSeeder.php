<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@vcet.edu.in'],
            [
                'name' => 'Admin User',
                'password' => 'password',
                'role' => 'super',
            ],
        );

        $this->call([
            AdmissionContentSeeder::class,
            AboutPageContentSeeder::class,
            AcademicsPageContentSeeder::class,
            ExamPageContentSeeder::class,
            MmsPageContentSeeder::class,
            ResearchPageContentSeeder::class,
            FacilitiesPageContentSeeder::class,
            FooterPageContentSeeder::class,
            StudentCareerPageContentSeeder::class,
            CommitteePageContentSeeder::class,
            DepartmentContentSeeder::class,
            FacultyContentSeeder::class,
            PlacementSeeder::class,
            HeroSlideSeeder::class,
            HomepageBannerSeeder::class,
            NoticeSeeder::class,
            EventSeeder::class,
        ]);
    }
}
