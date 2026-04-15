<?php

namespace Database\Seeders;

use App\Models\PageData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class MmsPageContentSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now()->toIso8601String();

        $pages = [
            'mms-home' => [
                'sliders' => [
                    [
                        'title' => 'Master of Management Studies (MBA)',
                        'subtitle' => 'Approved by AICTE, DTE Maharashtra and affiliated to University of Mumbai. NAAC Accredited.',
                        'image' => 'https://vcet.edu.in/mms/_MG_0233.jpg',
                    ],
                    [
                        'title' => 'Master of Management Studies (MBA)',
                        'subtitle' => 'Industry-ready management education with experiential and practical learning focus.',
                        'image' => 'https://vcet.edu.in/mms/gal1.jpg',
                    ],
                    [
                        'title' => 'Master of Management Studies (MBA)',
                        'subtitle' => 'Leadership, analytics, communication, and career readiness in one ecosystem.',
                        'image' => 'https://vcet.edu.in/mms/gal2.jpg',
                    ],
                    [
                        'title' => 'Master of Management Studies (MBA)',
                        'subtitle' => 'Strong mentoring and placement support with real business exposure.',
                        'image' => 'https://vcet.edu.in/mms/_MG_0252.jpg',
                    ],
                    [
                        'title' => 'Master of Management Studies (MBA)',
                        'subtitle' => 'A premium academic environment in the heart of Vasai.',
                        'image' => 'https://vcet.edu.in/mms/gal3.JPG',
                    ],
                    [
                        'title' => 'Master of Management Studies (MBA)',
                        'subtitle' => 'Future-ready curriculum aligned with industry expectations.',
                        'image' => 'https://vcet.edu.in/mms/gal4.jpeg',
                    ],
                    [
                        'title' => 'Master of Management Studies (MBA)',
                        'subtitle' => 'Workshops, seminars, and practical sessions throughout the program.',
                        'image' => 'https://vcet.edu.in/mms/_MG_0244.jpg',
                    ],
                ],
                'admission' => [
                    'heading' => 'Admissions Open For MMS',
                    'description' => 'Start your management journey with VCET MMS and build future-ready skills through practical, industry-linked learning.',
                    'banner' => 'https://vcet.edu.in/mms/VCET.BANNER.png',
                ],
                'notices' => [
                    [
                        'title' => 'MMS Admission',
                        'label' => 'Admissions',
                        'text' => 'Admissions open for MMS 2026-27 batch.',
                    ],
                    [
                        'title' => 'Internship',
                        'label' => 'Important',
                        'text' => 'Summer internship orientation schedule will be published soon.',
                    ],
                    [
                        'title' => 'Academic',
                        'label' => 'Update',
                        'text' => 'Department activity calendar update in progress.',
                    ],
                ],
                'notifications' => [
                    [
                        'title' => 'Orientation',
                        'text' => 'MMS Orientation Program details will be updated here.',
                    ],
                    [
                        'title' => 'Seminars & Workshops',
                        'text' => 'Workshop and seminar announcements will appear in this list.',
                    ],
                    [
                        'title' => 'Placement Drives',
                        'text' => 'Placement drive notifications will be managed from admin tabs.',
                    ],
                ],
                'internships' => [
                    [
                        'title' => 'Summer Internship Partner 1',
                        'altText' => 'VCET MMS internship partner logo',
                        'logo' => 'https://vcet.edu.in/mms/VCETLOGO.png',
                    ],
                    [
                        'title' => 'Summer Internship Partner 2',
                        'altText' => 'VCET MMS internship partner logo',
                        'logo' => 'https://vcet.edu.in/mms/VCETLOGO.png',
                    ],
                    [
                        'title' => 'Summer Internship Partner 3',
                        'altText' => 'VCET MMS internship partner logo',
                        'logo' => 'https://vcet.edu.in/mms/VCETLOGO.png',
                    ],
                ],
                'events' => [
                    [
                        'title' => 'MMS Event Showcase 1',
                        'eventTitle' => 'Industry Interaction Session',
                        'altText' => 'MMS event showcase image 1',
                        'image' => 'https://vcet.edu.in/mms/e1.png',
                    ],
                    [
                        'title' => 'MMS Event Showcase 2',
                        'eventTitle' => 'Leadership Workshop',
                        'altText' => 'MMS event showcase image 2',
                        'image' => 'https://vcet.edu.in/mms/e1.png',
                    ],
                    [
                        'title' => 'MMS Event Showcase 3',
                        'eventTitle' => 'Expert Talk Series',
                        'altText' => 'MMS event showcase image 3',
                        'image' => 'https://vcet.edu.in/mms/e1.png',
                    ],
                ],
                'testimonials' => [
                    [
                        'sectionTitle' => 'What Our Learners Say',
                        'name' => 'Vinay Mayekar',
                        'role' => 'Student',
                        'quote' => 'My journey at VCET MMS in Human Resources has been profoundly enriching.',
                    ],
                    [
                        'sectionTitle' => 'What Our Learners Say',
                        'name' => 'Mansi Sankhe',
                        'role' => 'Student',
                        'quote' => 'Pursuing MMS in Marketing at VCET was truly enriching with practical exposure.',
                    ],
                    [
                        'sectionTitle' => 'What Our Learners Say',
                        'name' => 'Janavi Rao',
                        'role' => 'Entrepreneur',
                        'quote' => 'Strong faculty mentoring and placement guidance shaped my professional journey.',
                    ],
                ],
                'videos' => [
                    [
                        'sectionTitle' => 'Experiential Learning Videos',
                        'videoTitle' => 'Role Play Session',
                        'posterAlt' => 'Role play session poster',
                        'videoUrl' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4',
                        'poster' => 'https://vcet.edu.in/mms/e1.png',
                        'videoFile' => null,
                    ],
                    [
                        'sectionTitle' => 'Experiential Learning Videos',
                        'videoTitle' => 'Industry Interaction',
                        'posterAlt' => 'Industry interaction session poster',
                        'videoUrl' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ElephantsDream.mp4',
                        'poster' => 'https://vcet.edu.in/mms/e1.png',
                        'videoFile' => null,
                    ],
                ],
                'documents' => [
                    [
                        'label' => 'First Year Syllabus',
                        'url' => 'https://vcet.edu.in/mms/FY.pdf',
                        'pdfFile' => null,
                    ],
                    [
                        'label' => 'Second Year Syllabus',
                        'url' => 'https://vcet.edu.in/mms/SY_syllabus.pdf',
                        'pdfFile' => null,
                    ],
                ],
                'updatedAt' => $now,
            ],

            'mms-scholarship' => [
                'overview' => [
                    [
                        'name' => 'Post Matric Scholarship',
                        'category' => 'Open / Reserved',
                        'description' => 'State-supported scholarship for eligible postgraduate students as per current government norms.',
                    ],
                    [
                        'name' => 'Minority Scholarship',
                        'category' => 'Minority',
                        'description' => 'Financial support scheme for eligible minority students pursuing MMS program.',
                    ],
                ],
                'minority' => [
                    'communities' => 'Muslim, Christian, Sikh, Buddhist, Jain, Parsi',
                    'purpose' => 'Tuition fee and academic support for eligible minority students.',
                ],
                'ebc' => [
                    [
                        'schemeName' => 'EBC Concession',
                        'grDates' => 'As per latest state GR circular',
                        'category' => 'Economically Backward Class',
                    ],
                ],
                'categoryBased' => [
                    [
                        'name' => 'SC/ST Scholarship',
                        'category' => 'SC / ST',
                        'authority' => 'Government of Maharashtra',
                    ],
                    [
                        'name' => 'OBC / SBC Support',
                        'category' => 'OBC / SBC',
                        'authority' => 'Social Justice Department',
                    ],
                ],
                'portal' => [
                    'name' => 'MahaDBT Portal',
                    'url' => 'https://mahadbt.maharashtra.gov.in',
                ],
                'pdf' => [
                    [
                        'fileUrl' => '/pdfs/Admission/DocumentsRequired/FIRST-YEAR-M.M.S-ADMISSION-2025-2026-CAP-DOCUMENTS-FEE-STRUCTURE(1).pdf',
                        'label' => 'Scholarship and Required Documents Reference',
                    ],
                ],
                'updatedAt' => $now,
            ],

            'mms-documents' => [
                'overview' => [
                    ['requirement' => 'Original documents for verification', 'copies' => '1 set'],
                    ['requirement' => 'Self-attested photocopies for submission', 'copies' => '3 sets'],
                ],
                'admissionDocs' => [
                    'CAP allotment letter',
                    'MMS admission form printout',
                ],
                'academicDocs' => [
                    'SSC mark sheet',
                    'HSC / Diploma mark sheet',
                    'Graduation mark sheets and degree certificate',
                ],
                'personalDocs' => [
                    'Aadhaar card',
                    'Domicile / nationality certificate',
                    'Passport size photographs',
                ],
                'categoryDocs' => [
                    'Caste certificate (if applicable)',
                    'Caste validity certificate (if applicable)',
                    'Non-creamy layer certificate (if applicable)',
                ],
                'specialDocs' => [
                    'Gap certificate / affidavit (if applicable)',
                    'Income certificate for scholarship / concession (if applicable)',
                ],
                'additionalDocs' => 'All certificates should be readable and valid on the date of admission confirmation.',
                'checklistPdf' => [
                    [
                        'fileUrl' => '/pdfs/Admission/DocumentsRequired/FIRST-YEAR-M.M.S-ADMISSION-2025-2026-CAP-DOCUMENTS-FEE-STRUCTURE(1).pdf',
                        'label' => 'MMS Admission Document Checklist',
                    ],
                ],
                'updatedAt' => $now,
            ],

            'mms-fees' => [
                'overview' => [
                    ['categoryName' => 'Open Category', 'studentType' => 'All', 'amount' => 'As per FRA'],
                    ['categoryName' => 'Reserved Category', 'studentType' => 'Eligible', 'amount' => 'As per applicable concession'],
                ],
                'categoryDetails' => [
                    'openFees' => 'As per FRA circular',
                    'obcFeesMale' => 'As per prevailing rules',
                    'obcFeesFemale' => 'As per prevailing rules',
                    'sbcFees' => 'As per prevailing rules',
                    'scstFees' => 'As per prevailing rules',
                ],
                'concessionReq' => [
                    'documents' => 'Income certificate, caste documents, and valid ID proof.',
                    'formReq' => 'Concession application form duly signed by student and guardian.',
                    'portalLink' => 'https://mahadbt.maharashtra.gov.in',
                ],
                'offlinePayment' => [
                    [
                        'mode' => 'Demand Draft / Challan',
                        'payeeName' => 'Principal, VCET',
                        'location' => 'Accounts Section, VCET Campus',
                    ],
                ],
                'onlinePayment' => [
                    [
                        'accountName' => 'Vidyavardhini\'s College of Engineering and Technology',
                        'bankName' => 'Bank of Maharashtra',
                        'accountNumber' => '0000000000000000',
                        'accountType' => 'Savings',
                        'ifsc' => 'MAHB0000000',
                    ],
                ],
                'transactionReq' => [
                    'utrReq' => 'Keep UTR / transaction reference number for verification.',
                    'mentionOnForm' => 'Mention student name, branch, and mobile number in remarks.',
                ],
                'feePdf' => [
                    [
                        'fileUrl' => '/pdfs/Admission/Cut-off(25-26)/MMS-CUT-OFF-25-26-New.pdf',
                        'label' => 'MMS Fee / Cut-off Reference',
                    ],
                ],
                'updatedAt' => $now,
            ],
        ];

        foreach ($pages as $slug => $data) {
            PageData::query()->updateOrCreate(
                ['slug' => $slug],
                ['data' => $data]
            );
        }
    }
}
