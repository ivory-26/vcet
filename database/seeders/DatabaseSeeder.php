<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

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
            ResearchPageContentSeeder::class,
        ]);
    }
}
