<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ExploreUsItem;

class ExploreUsItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            ['identifier' => 'video', 'title' => 'Video', 'icon' => 'PlayCircle', 'url' => 'https://www.youtube.com/watch?v=8He2x-kDRkQ'],
            ['identifier' => 'erp', 'title' => 'ERP Portal', 'icon' => 'Monitor', 'url' => 'https://erp.vcet.edu.in/login.htm'],
            ['identifier' => 'convocation', 'title' => 'Convocation', 'icon' => 'GraduationCap', 'url' => null],
        ];

        foreach ($items as $item) {
            ExploreUsItem::updateOrCreate(['identifier' => $item['identifier']], $item);
        }
    }
}
