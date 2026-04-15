<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing events to ensure only user-uploaded data is seeded
        Event::truncate();

        $events = [
            [
                'title' => 'Oscillations 2026 and VNPS 2026',
                'organizer' => '',
                'description' => 'Technical Paper Presentation and Vidyavardhini\'s National-level Project Showcase',
                'date' => '2026-04-01',
                'time' => '',
                'venue' => '',
                'category' => 'Technical',
                'status' => 'Completed',
                'is_featured' => true,
                'is_active' => true,
                'image_name' => 'images/Events/Oscillations-26.png',
                'image_mime_type' => 'image/png',
            ],
            [
                'title' => 'NSM Sponsored HPC FDP 2026',
                'organizer' => 'Department of Computer Science and Data Science, Department of Information Technology, Department of Civil Engineering & CDAC Pune ',
                'description' => 'A comprehensive Faculty Development Program on High Performance Computing, proudly sponsored by the National Supercomputing Mission.',
                'date' => '2026-03-01',
                'time' => '',
                'venue' => '',
                'category' => 'Academic',
                'status' => 'Completed',
                'is_featured' => false,
                'is_active' => true,
                'pdf_name' => 'pdfs/Events/NSM_-Sponsored_HPC_FDP_VCET_Brochure_2026.pdf',
                'pdf_mime_type' => 'application/pdf',
            ],
            [
                'title' => 'NSS Blood Donation Drive 2026',
                'organizer' => 'NSS Unit of VCET',
                'description' => 'A small gesture can save lives. Join our annual blood donation camp and contribute to the community.',
                'date' => '2025-10-30',
                'time' => '09:00 AM - 05:00PM',
                'venue' => '',
                'category' => 'Social',
                'status' => 'Completed',
                'is_featured' => false,
                'is_active' => true,
                'pdf_name' => 'pdfs/Events/blood-donation-banner-6.pdf',
                'pdf_mime_type' => 'application/pdf',
            ],
            [
                'title' => 'VNPS 2026 - National Project Showcase',
                'organizer' => 'VCET Research Cell',
                'description' => 'Vidyavardhini\'s National-level Project Showcase. Present your engineering innovations and compete with the best brains in the country.',
                'date' => '2026-04-02',
                'time' => '',
                'venue' => '',
                'category' => 'Technical',
                'status' => 'Completed',
                'is_featured' => true,
                'is_active' => true,
                'external_link' => 'https://vcet.edu.in/VNPS2026/',
                'external_link_label' => 'Register for VNPS 2026',
            ],
        ];

        foreach ($events as $eventData) {
            Event::create($eventData);
        }

        \App\Support\PublicApiCache::bust();
    }
}
