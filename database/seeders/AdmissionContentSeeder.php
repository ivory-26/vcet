<?php

namespace Database\Seeders;

use App\Models\AdmissionItem;
use App\Models\AdmissionSection;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class AdmissionContentSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->sections() as $sectionData) {
            $items = $sectionData['items'];
            unset($sectionData['items']);

            $section = AdmissionSection::query()->updateOrCreate(
                ['slug' => $sectionData['slug']],
                $sectionData,
            );

            $this->upsertItems($section, $items);
        }
    }

    private function upsertItems(AdmissionSection $section, array $items): void
    {
        foreach ($items as $index => $itemData) {
            $existing = AdmissionItem::query()
                ->where('admission_section_id', $section->id)
                ->where('title', $itemData['title'])
                ->first();

            $values = [
                ...$itemData,
                'admission_section_id' => $section->id,
                'sort_order' => $itemData['sort_order'] ?? $index,
                'is_active' => $itemData['is_active'] ?? true,
            ];

            if ($existing) {
                foreach ([
                    'image_name',
                    'image_mime_type',
                    'image_size',
                    'image_content',
                    'pdf_name',
                    'pdf_mime_type',
                    'pdf_size',
                    'pdf_content',
                ] as $column) {
                    if (! array_key_exists($column, $values) || $values[$column] === null) {
                        $values[$column] = $existing->{$column};
                    }
                }
            }

            AdmissionItem::query()->updateOrCreate(
                [
                    'admission_section_id' => $section->id,
                    'title' => $itemData['title'],
                ],
                $values,
            );
        }
    }

    private function sections(): array
    {
        return [
            [
                'slug' => 'courses-intake',
                'navigation_title' => 'Admission Courses and Intake',
                'title' => 'Courses and Intake',
                'summary' => 'Number of seats and course details',
                'description' => 'Editable admission course matrix for undergraduate, postgraduate, and management programs.',
                'section_type' => 'course_list',
                'has_dropdown' => false,
                'dropdown_key' => null,
                'is_active' => true,
                'sort_order' => 0,
                'content' => [
                    'tabs' => [
                        ['key' => 'all', 'label' => 'All Program Course'],
                        ['key' => 'ug', 'label' => 'Under Graduate Course'],
                        ['key' => 'pg', 'label' => 'Post Graduate Program'],
                        ['key' => 'mgmt', 'label' => 'Management Course Program'],
                    ],
                    'section_headings' => [
                        'ug' => 'Under Graduate Program',
                        'pg' => 'Post Graduate Program',
                        'mgmt' => 'Management Program',
                    ],
                ],
                'items' => [
                    ['item_type' => 'course', 'title' => 'Computer Engineering', 'category' => 'UG', 'intake' => 180],
                    ['item_type' => 'course', 'title' => 'Computer Science and Engineering (Data Science)', 'category' => 'UG', 'intake' => 180],
                    ['item_type' => 'course', 'title' => 'Information Technology', 'category' => 'UG', 'intake' => 60],
                    ['item_type' => 'course', 'title' => 'Artificial Intelligence and Data Science', 'category' => 'UG', 'intake' => 120],
                    ['item_type' => 'course', 'title' => 'Mechanical Engineering', 'category' => 'UG', 'intake' => 60],
                    ['item_type' => 'course', 'title' => 'Electronics and Telecommunication Engineering', 'category' => 'UG', 'intake' => 60],
                    ['item_type' => 'course', 'title' => 'Civil Engineering', 'category' => 'UG', 'intake' => 60],
                    ['item_type' => 'course', 'title' => 'M.E. Civil (Structural Engineering)', 'category' => 'PG', 'intake' => 24],
                    ['item_type' => 'course', 'title' => 'M.E. (Computer Engineering)', 'category' => 'PG', 'intake' => 24],
                    ['item_type' => 'course', 'title' => 'Master Of Management Studies (MMS)', 'category' => 'Management', 'intake' => 120],
                ],
            ],
            [
                'slug' => 'fees-structure',
                'navigation_title' => 'Admission Fees Structure',
                'title' => 'Fees Structure 25-26',
                'summary' => '25-26 Fee Structure PDF',
                'description' => 'Official fee schedules and downloadable fee-structure files for admissions.',
                'section_type' => 'document_list',
                'has_dropdown' => false,
                'dropdown_key' => null,
                'is_active' => true,
                'sort_order' => 1,
                'content' => [
                    'badge' => 'Academic Administration',
                    'heading' => 'Fee Structure',
                    'intro' => 'Official fee schedules for the 2025-26 session, providing transparent breakdowns for all undergraduate and postgraduate programs.',
                    'table_heading' => 'Program Documentation',
                ],
                'items' => [
                    [
                        'item_type' => 'document',
                        'title' => 'FE Fee Structure',
                        'description' => 'First Year Engineering fee details for 2025-26.',
                        'academic_year' => '2025-26',
                        'category' => 'Engineering',
                        'external_url' => 'https://vcet.edu.in/wp-content/uploads/2025/08/Marthi-English-F.E-2025-26-1.pdf',
                    ],
                    [
                        'item_type' => 'document',
                        'title' => 'FE Admission Fee Structure & Documents Required',
                        'description' => 'CAP documents and fee structure for First Year Engineering admission.',
                        'academic_year' => '2025-26',
                        'category' => 'Engineering',
                        'external_url' => 'https://vcet.edu.in/wp-content/uploads/2025/09/FIRST-YEAR-ENGINEERING-ADMISSION-2025-2026-CAP-DOCUMENTS-FEE-STRUCTURE.pdf',
                    ],
                    [
                        'item_type' => 'document',
                        'title' => 'Direct SE Fee Structure',
                        'description' => 'Direct Second Year Engineering fee structure and CAP documents.',
                        'academic_year' => '2025-26',
                        'category' => 'Engineering',
                        'external_url' => 'https://vcet.edu.in/wp-content/uploads/2025/08/DIRECT-SECOND-YEAR-ENGINEERING-ADMISSION-2025-2026-CAP-DOCUMENTS-FEE-STRUCTURE.pdf',
                    ],
                    [
                        'item_type' => 'document',
                        'title' => 'DSE Admission Fee Structure & Documents Required',
                        'description' => 'Direct Second Year Engineering admission fee structure and required documents.',
                        'academic_year' => '2025-26',
                        'category' => 'Engineering',
                        'external_url' => 'https://vcet.edu.in/wp-content/uploads/2025/09/DIRECT-SECOND-YEAR-ENGINEERING-ADMISSION-2025-2026-CAP-DOCUMENTS-FEE-STRUCTURE-1.pdf',
                    ],
                    [
                        'item_type' => 'document',
                        'title' => 'M.E. Fee Structure',
                        'description' => 'Masters of Engineering program fee details.',
                        'academic_year' => '2025-26',
                        'category' => 'Post Graduate',
                        'external_url' => 'https://vcet.edu.in/wp-content/uploads/2025/08/FIRST-YEAR-M.-E.-ADMISSION-2025-2026-CAP-DOCUMENTS-FEE-STRUCTURE.pdf',
                    ],
                    [
                        'item_type' => 'document',
                        'title' => 'MMS Fee Structure',
                        'description' => 'Master of Management Studies program fee details.',
                        'academic_year' => '2025-26',
                        'category' => 'Management',
                        'external_url' => 'https://vcet.edu.in/wp-content/uploads/2025/08/FIRST-YEAR-M.M.S-ADMISSION-2025-2026-CAP-DOCUMENTS-FEE-STRUCTURE.pdf',
                    ],
                ],
            ],
            [
                'slug' => 'scholarships',
                'navigation_title' => 'Admission Scholarships',
                'title' => 'Scholarships',
                'summary' => null,
                'description' => 'Government and AICTE scholarship links currently shown on the admissions page.',
                'section_type' => 'document_list',
                'has_dropdown' => true,
                'dropdown_key' => 'group_key',
                'is_active' => true,
                'sort_order' => 2,
                'content' => [
                    'notice' => 'Please ensure all scholarship applications are submitted before the official state deadlines to avoid rejection.',
                    'groups' => [
                        ['key' => 'govt', 'label' => 'Government Scholarships'],
                        ['key' => 'aicte', 'label' => 'AICTE & Notices'],
                    ],
                ],
                'items' => [
                    ['item_type' => 'document', 'title' => 'Rajarshi Chhatrapati Shahu Maharaj Shikshan Shulkh Shishyavrutti Yojna - EBC', 'group_key' => 'govt', 'group_label' => 'Government Scholarships', 'category' => 'State Funded', 'external_url' => 'https://vcet.edu.in/wp-content/uploads/2022/11/Rajarshi-Chhatrapati-Shahu-Maharaj-Shikshan-Shulkh-Shishyavrutti-Yojna-EBC..pdf'],
                    ['item_type' => 'document', 'title' => 'Post Matric Scholarship to OBC Students - OBC Scholarship', 'group_key' => 'govt', 'group_label' => 'Government Scholarships', 'category' => 'State Funded', 'external_url' => 'https://vcet.edu.in/wp-content/uploads/2022/11/Post-Matric-Scholarship-to-OBC-Students-OBC-Scholarship.pdf'],
                    ['item_type' => 'document', 'title' => 'Tuition Fees and Examination Fees to OBC Students - OBC Freeship', 'group_key' => 'govt', 'group_label' => 'Government Scholarships', 'category' => 'State Funded', 'external_url' => 'https://vcet.edu.in/wp-content/uploads/2022/11/Tuition-Fees-and-Examination-Fees-to-OBC-Students-OBC-Freeship.pdf'],
                    ['item_type' => 'document', 'title' => 'Scholarship Scheme for State Minority Communities Pursuing Higher Professional Education - Technical Course DTE', 'group_key' => 'govt', 'group_label' => 'Government Scholarships', 'category' => 'State Funded', 'external_url' => 'https://vcet.edu.in/wp-content/uploads/2022/11/Scholarship-Scheme-for-State-Minority-Communities-Pursuing-Higher-Professional-Education-Technical-Course-DTE..pdf'],
                    ['item_type' => 'document', 'title' => 'Post Matric Scholarship to SBC Students - SBC Scholarship', 'group_key' => 'govt', 'group_label' => 'Government Scholarships', 'category' => 'State Funded', 'external_url' => 'https://vcet.edu.in/wp-content/uploads/2022/11/Post-Matric-Scholarship-to-SBC-Students-SBC-Scholarship.pdf'],
                    ['item_type' => 'document', 'title' => 'Tuition Fees and Examination Fees to SBC Students - SBC Freeship', 'group_key' => 'govt', 'group_label' => 'Government Scholarships', 'category' => 'State Funded', 'external_url' => 'https://vcet.edu.in/wp-content/uploads/2022/11/Tuition-Fees-and-Examination-Fees-to-SBC-Students-SBC-Freeship.pdf'],
                    ['item_type' => 'document', 'title' => 'Post Matric Scholarship Scheme - Government of India - ST Scholarship', 'group_key' => 'govt', 'group_label' => 'Government Scholarships', 'category' => 'State Funded', 'external_url' => 'https://vcet.edu.in/wp-content/uploads/2022/11/Post-Matric-Scholarship-Scheme-Government-of-India-ST-Scholarship.pdf'],
                    ['item_type' => 'document', 'title' => 'Government of India Post-Matric Scholarship for SC Category', 'group_key' => 'govt', 'group_label' => 'Government Scholarships', 'category' => 'State Funded', 'external_url' => 'https://vcet.edu.in/wp-content/uploads/2022/11/Government-of-India-Post-Matric-Scholarship-for-SC-Category.pdf'],
                    ['item_type' => 'document', 'title' => 'Post-Matric Tuition Fee and Examination Fee SC Category Freeship', 'group_key' => 'govt', 'group_label' => 'Government Scholarships', 'category' => 'State Funded', 'external_url' => 'https://vcet.edu.in/wp-content/uploads/2022/11/Post-Matric-Tuition-Fee-and-Examination-Fee-SC-Category-Freeship.pdf'],
                    ['item_type' => 'document', 'title' => 'Post Matric Scholarship to VJNT Students VJ-DT-NT Scholarship', 'group_key' => 'govt', 'group_label' => 'Government Scholarships', 'category' => 'State Funded', 'external_url' => 'https://vcet.edu.in/wp-content/uploads/2022/11/Post-Matric-Scholarship-to-VJNT-Students-VJ-DT-NT-Scholarship.pdf'],
                    ['item_type' => 'document', 'title' => 'Tuition Fees and Examination Fees to VJNT Students - VJ-DT-NT Freeship', 'group_key' => 'govt', 'group_label' => 'Government Scholarships', 'category' => 'State Funded', 'external_url' => 'https://vcet.edu.in/wp-content/uploads/2022/11/Tuition-Fees-and-Examination-Fees-to-VJNT-Students-VJ-DT-NT-Freeship.pdf'],
                    ['item_type' => 'document', 'title' => 'Vocational Education Fee Reimbursement ST Category Freeship', 'group_key' => 'govt', 'group_label' => 'Government Scholarships', 'category' => 'State Funded', 'external_url' => 'https://vcet.edu.in/wp-content/uploads/2022/11/Vocational-Education-Fee-Reimbursement-ST-Category-Freeship.pdf'],
                    ['item_type' => 'document', 'title' => 'AICTE Swanath Scheme Document_Sept 2021', 'group_key' => 'aicte', 'group_label' => 'AICTE & Notices', 'category' => 'Technical Education', 'external_url' => 'https://vcet.edu.in/wp-content/uploads/2021/12/AICTE-Swanath-Scheme-Document_Sept-2021-1.pdf'],
                    ['item_type' => 'document', 'title' => 'Brief Summary_Swanath', 'group_key' => 'aicte', 'group_label' => 'AICTE & Notices', 'category' => 'Technical Education', 'external_url' => 'https://vcet.edu.in/wp-content/uploads/2021/12/Brief-Summary_Swanath-1.pdf'],
                    ['item_type' => 'document', 'title' => 'AICTE SCHOLARSHIP Schemes 2021-22', 'group_key' => 'aicte', 'group_label' => 'AICTE & Notices', 'category' => 'Technical Education', 'external_url' => 'https://vcet.edu.in/wp-content/uploads/2021/12/AICTE-SCHOLARSHIP-Schemes-2021-22-2.pdf'],
                    ['item_type' => 'document', 'title' => 'Scholarship/Freeship Notice 2023-24', 'group_key' => 'aicte', 'group_label' => 'AICTE & Notices', 'category' => 'Technical Education', 'external_url' => 'https://vcet.edu.in/wp-content/uploads/2023/08/NOTICE-WEBSITE.pdf'],
                ],
            ],
            [
                'slug' => 'brochure',
                'navigation_title' => 'Admission Brochure',
                'title' => 'Brochure',
                'summary' => 'Brochure PDF',
                'description' => 'College brochure overview and brochure download metadata.',
                'section_type' => 'document_list',
                'has_dropdown' => false,
                'dropdown_key' => null,
                'is_active' => true,
                'sort_order' => 3,
                'content' => [
                    'heading' => 'College Brochure',
                    'intro' => 'Get a comprehensive overview of VCET - our programs, campus, facilities, achievements, and more - all in one place.',
                    'description' => 'Explore everything about Vidyavardhini\'s College of Engineering and Technology - our rich legacy, diverse programs, cutting-edge facilities, and vibrant campus life.',
                ],
                'items' => [
                    [
                        'item_type' => 'document',
                        'title' => 'VCET College Brochure',
                        'description' => 'College brochure PDF used on the admissions brochure page.',
                        'category' => 'Brochure',
                        ...$this->localPdfAttributes('vcet-brochure.pdf'),
                    ],
                ],
            ],
            [
                'slug' => 'documents-required',
                'navigation_title' => 'Admission Documents Required',
                'title' => 'Documents Required',
                'summary' => 'Document Required PDF',
                'description' => 'Required admissions documentation currently shown on the website.',
                'section_type' => 'document_list',
                'has_dropdown' => false,
                'dropdown_key' => null,
                'is_active' => true,
                'sort_order' => 4,
                'content' => [
                    'heading' => 'Required Documentation',
                ],
                'items' => [
                    ['item_type' => 'document', 'title' => 'FE Admission Documents Required', 'description' => 'List of documents and fee structure for First Year Engineering admission under CAP.', 'tag' => 'UG - First Year', 'category' => 'Engineering', 'external_url' => 'https://vcet.edu.in/wp-content/uploads/2025/08/FIRST-YEAR-ENGINEERING-ADMISSION-2025-2026-CAP-DOCUMENTS-FEE-STRUCTURE.pdf'],
                    ['item_type' => 'document', 'title' => 'DSE Admission Documents Required', 'description' => 'Required documents and fee structure for Direct Second Year Engineering admission.', 'tag' => 'UG - Direct SE', 'category' => 'Engineering', 'external_url' => 'https://vcet.edu.in/wp-content/uploads/2025/08/DIRECT-SECOND-YEAR-ENGINEERING-ADMISSION-2025-2026-CAP-DOCUMENTS-FEE-STRUCTURE.pdf'],
                    ['item_type' => 'document', 'title' => 'M.E. Admission Documents Required', 'description' => 'Documents and fee structure for First Year M.E. admission under CAP.', 'tag' => 'PG - M.E.', 'category' => 'Post Graduate', 'external_url' => 'https://vcet.edu.in/wp-content/uploads/2025/08/FIRST-YEAR-M.-E.-ADMISSION-2025-2026-CAP-DOCUMENTS-FEE-STRUCTURE.pdf'],
                    ['item_type' => 'document', 'title' => 'MMS Admission Documents Required', 'description' => 'Documents and fee structure for First Year M.M.S admission under CAP.', 'tag' => 'Management - MMS', 'category' => 'Management', 'external_url' => 'https://vcet.edu.in/wp-content/uploads/2025/08/FIRST-YEAR-M.M.S-ADMISSION-2025-2026-CAP-DOCUMENTS-FEE-STRUCTURE.pdf'],
                ],
            ],
            [
                'slug' => 'cut-off',
                'navigation_title' => 'Admission Cut Off',
                'title' => 'Cut Off Details',
                'summary' => '24-25 Cutoff percentage PDF',
                'description' => 'CAP cut-off archive with year/category metadata ready for dropdown-driven frontend filters.',
                'section_type' => 'document_list',
                'has_dropdown' => true,
                'dropdown_key' => 'academic_year',
                'is_active' => true,
                'sort_order' => 5,
                'content' => [
                    'heading' => 'Centralized Admission Process',
                    'subheading' => 'Archive of CAP Round cut-offs for various years',
                ],
                'items' => [
                    ['item_type' => 'document', 'title' => 'F.E. (First Year Engineering) 2025-26', 'academic_year' => '2025-26', 'badge' => 'New', 'category' => 'Engineering', 'external_url' => 'https://vcet.edu.in/wp-content/uploads/2026/02/F.E-CUT-OFF-25-26-New.pdf'],
                    ['item_type' => 'document', 'title' => 'M.E. (Masters of Engineering) 2025-26', 'academic_year' => '2025-26', 'badge' => 'New', 'category' => 'Engineering', 'external_url' => 'https://vcet.edu.in/wp-content/uploads/2026/02/ME-CUT-OFF-25-26-New.pdf'],
                    ['item_type' => 'document', 'title' => 'DSE (Direct Second Year) 2025-26', 'academic_year' => '2025-26', 'badge' => 'New', 'category' => 'Engineering', 'external_url' => 'https://vcet.edu.in/wp-content/uploads/2026/02/DSE-CUT-OFF-25-26-New.pdf'],
                    ['item_type' => 'document', 'title' => 'MMS (Master of Management Studies) 2025-26', 'academic_year' => '2025-26', 'badge' => 'New', 'category' => 'Management', 'external_url' => 'https://vcet.edu.in/wp-content/uploads/2026/02/MMS-CUT-OFF-25-26-New.pdf'],
                    ['item_type' => 'document', 'title' => 'First Year Engineering 2022-23', 'academic_year' => '2022-23', 'category' => 'Engineering', 'external_url' => 'https://vcet.edu.in/wp-content/uploads/2023/05/FIRST-YEAR-ENGINEERING-CUT-OFF-22-23.pdf'],
                ],
            ],
        ];
    }

    private function localPdfAttributes(string $fileName): array
    {
        $path = public_path('pdfs'.DIRECTORY_SEPARATOR.$fileName);

        if (! File::exists($path)) {
            return [];
        }

        return [
            'pdf_name' => $fileName,
            'pdf_mime_type' => File::mimeType($path) ?: 'application/pdf',
            'pdf_size' => File::size($path),
            'pdf_content' => null,
        ];
    }
}
