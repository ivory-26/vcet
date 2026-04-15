<?php

namespace Database\Seeders;

use App\Models\Notice;
use App\Models\User;
use Illuminate\Database\Seeder;

class NoticeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@vcet.edu.in')->first();
        $adminId = $admin ? $admin->id : 1;

        $notices = [
            [
                'title' => 'First Year (FE) Cut-Off 2025-26',
                'body' => 'The cut-off marks for First Year (FE) admissions for the academic year 2025-26 have been released.',
                'type' => 'admission',
                'is_active' => true,
                'pdf_name' => 'pdfs/Notices/UPDATED-CUT-OFF-F.E-25-26.pdf',
                'pdf_mime_type' => 'application/pdf',
                'pdf_size' => 77924,
                'added_by' => $adminId,
            ],
            [
                'title' => 'Direct Second Year (DSE) Cut-Off 2025-26',
                'body' => 'The cut-off marks for Direct Second Year (DSE) admissions for the academic year 2025-26 have been released.',
                'type' => 'admission',
                'is_active' => true,
                'pdf_name' => 'pdfs/Notices/DSE-CUT-OFF-25-26-New.pdf',
                'pdf_mime_type' => 'application/pdf',
                'pdf_size' => 119187,
                'added_by' => $adminId,
            ],
            [
                'title' => 'Freeship and Scholarship Notice',
                'body' => 'Important notice regarding Freeship and Scholarship applications for all eligible students.',
                'type' => 'general',
                'is_active' => true,
                'pdf_name' => 'pdfs/Notices/Freeship.pdf',
                'pdf_mime_type' => 'application/pdf',
                'pdf_size' => 135941,
                'added_by' => $adminId,
            ],
            [
                'title' => 'Master of Engineering (ME) Cut-Off 2025-26',
                'body' => 'Download the official cut-off list for Master of Engineering (ME) admissions for the academic year 2025-26.',
                'type' => 'admission',
                'is_active' => true,
                'pdf_name' => 'pdfs/Notices/ME-CUT-OFF-25-26-New.pdf',
                'pdf_mime_type' => 'application/pdf',
                'pdf_size' => 102854,
                'added_by' => $adminId,
            ],
            [
                'title' => 'Master of Management Studies (MMS/MBA) Cut-Off 2025-26',
                'body' => 'The cut-off merit list for Master of Management Studies (MMS) admissions 2025-26 is now available.',
                'type' => 'admission',
                'is_active' => true,
                'pdf_name' => 'pdfs/Notices/MMS-CUT-OFF-25-26-New.pdf',
                'pdf_mime_type' => 'application/pdf',
                'pdf_size' => 99500,
                'added_by' => $adminId,
            ],
            [
                'title' => 'Admission Enquiry Form 2026-27 (FE Engineering)',
                'body' => '',
                'type' => 'admission',
                'is_active' => true,
                'link_url' => 'https://forms.gle/uh7sZS5JLzn2RecG7',
                'link_label' => 'Fill FE Enquiry Form',
                'added_by' => $adminId,
            ],
            [
                'title' => 'Admission Enquiry Form 2026-27 (ME Engineering)',
                'body' => '',
                'type' => 'admission',
                'is_active' => true,
                'link_url' => 'https://forms.gle/kb1AXRDA4xGeo3kT7',
                'link_label' => 'Fill ME Enquiry Form',
                'added_by' => $adminId,
            ],
            [
                'title' => 'Admission Enquiry Form 2026-27 (MMS/MBA)',
                'body' => '',
                'type' => 'admission',
                'is_active' => true,
                'link_url' => 'https://forms.gle/VF3BzuyNPp2u3cBT9',
                'link_label' => 'Fill MMS Enquiry Form',
                'added_by' => $adminId,
            ],
        ];

        foreach ($notices as $noticeData) {
            Notice::updateOrCreate(
                ['title' => $noticeData['title']],
                $noticeData
            );
        }

        \App\Support\PublicApiCache::bust();
    }
}
