<?php

namespace Database\Seeders;

use App\Models\PageData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class AboutPageContentSeeder extends Seeder
{
    public function run(): void
    {
        $sections = $this->sections();

        foreach ($sections as $slug => $data) {
            PageData::query()->updateOrCreate(
                ['slug' => "about/{$slug}"],
                ['data' => $data]
            );
        }
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function sections(): array
    {
        $now = Carbon::now()->toIso8601String();

        return [
            'overview' => [
                'slug' => 'overview',
                'name' => 'Institute Overview',
                'description' => 'Institutional history, accreditation, and quick facts.',
                'paragraphs' => [
                    'Vidyavardhini means a Body committed to enhancement of Knowledge. Vidyavardhini was established as a registered society in 1970 by late Padmashri H. G. alias Bhausaheb Vartak for the noble cause of education in rural areas. The society has consistently worked to make quality education accessible, relevant, and socially meaningful for generations of learners. Its legacy continues through institutions that blend academic rigor, ethical values, and service orientation.',
                    "Vidyavardhini's College of Engineering and Technology, Vasai is located on the sprawling campus of Vidyavardhini, spread over an area of 12.27 acres. It is a short, two minutes walk from Vasai Road (W) Railway Station and is also accessible by road from Mumbai, making the campus highly connected for students, faculty, and visitors across the region for daily commuting and academic activities.",
                    'Vidyavardhini Society received approval from AICTE to start the new college of Engineering and Technology with effect from July, 1994. The college is affiliated to the University of Mumbai for the four year degree program leading to the degree of Bachelor of Engineering. Over time, VCET has expanded with contemporary programs, strong industry interactions, and an institutional focus on employability, innovation, and outcome-based education.',
                ],
                'accreditation' => [
                    'Approved by AICTE',
                    'DTE Maharashtra',
                    'Affiliated to University of Mumbai',
                    'NBA Accredited',
                    'NAAC Accredited (B++)',
                ],
                'facts' => [
                    ['label' => 'Established', 'value' => '1994', 'displayOrder' => 1, 'isActive' => true],
                    ['label' => 'Acres Campus', 'value' => '12.27', 'displayOrder' => 2, 'isActive' => true],
                    ['label' => 'Students', 'value' => '5000+', 'displayOrder' => 3, 'isActive' => true],
                    ['label' => 'Faculty', 'value' => '200+', 'displayOrder' => 4, 'isActive' => true],
                ],
                'updatedAt' => $now,
            ],
            'president-desk' => [
                'slug' => 'president-desk',
                'name' => "President's Desk",
                'description' => 'Leadership message and profile of the President.',
                'intro' => [
                    'name' => 'Mr. Vikas Vartak',
                    'role' => 'President, Vidyavardhini Education Society',
                    'highlightQuote' => 'The main aim of the college is to help students grow in all aspects of life.',
                    'closingQuote' => "Vidyavardhini's College of Engineering and Technology is an excellent choice for your career and growth. We remain committed to shaping the engineers and leaders of tomorrow.",
                    'image' => '/images/About Us/President_s Desk/Mr._Vikas_Vartak.jpg',
                    'isActive' => true,
                ],
                'messageParagraphs' => [
                    "Vidyavardhini's College of Engineering and Technology is located in Vasai, just a short distance from Vasai Railway Station. Affiliated to the University of Mumbai, the college offers Bachelor's degree programmes in Engineering, combining strong academics with a vibrant campus culture.",
                    'Our experienced and well-qualified faculty are always supportive, and our well-equipped laboratories ensure students gain hands-on practical knowledge. The college actively encourages participation in extracurricular and co-curricular activities through various student committees, helping every student develop holistically.',
                    "Our Placement and Training Cell prepares students for the professional world through rigorous training and connects them with leading IT and core engineering companies. Alumni of VCET have secured positions at organisations such as TCS, Infosys, and Byju's, and continue to credit the institution for their growth and success.",
                ],
                'updatedAt' => $now,
            ],
            'principal-desk' => [
                'slug' => 'principal-desk',
                'name' => "Principal's Desk",
                'description' => 'Leadership message and profile of the Principal.',
                'intro' => [
                    'name' => 'Dr. Rakesh Himte',
                    'role' => 'Principal',
                    'highlightQuote' => "Our cherished motto is the 'overall empowerment of students' for their all-round development.",
                    'closingQuote' => 'I appeal to all of you one more time — give your best and make VCET one of the finest learning centres among its peers. I wish you all good luck and greater success in your future endeavours. Proud VCETites, keep that energy and spirit alive as we write more success stories together.',
                    'image' => '/images/About Us/Principal_sDesk/Dr.Rakesh-Himte.jpg',
                    'isActive' => true,
                ],
                'messageParagraphs' => [
                    "As a proud VCETite, our cherished motto is the 'overall empowerment of students' for their all-round development. Today, education means much more than merely acquiring knowledge — our focus has always been on building character, honing skills, and improving the employability of our young talent. VCET's culture and the strong foundation it provides have assisted students in achieving their educational objectives and ensuring a brighter future.",
                    'On the academic front, we maintained our reputation and renewed our commitment to consistency in the years ahead. At the infrastructure level, the Ground and 1st Floors have been renovated, with work on remaining floors underway — changes that have meaningfully elevated the ambience of VCET.',
                    "We also wholeheartedly responded to the government's appeal for community service by launching UDAAN, our community services wing. Under the Swachha Bhaarat Abhiyaan, we spread awareness and worked to keep our surroundings clean and green. Volunteers led campaigns and learning support activities that deepened our understanding of social responsibility and active citizenship.",
                    'On the placement front, the Training and Placement Committee set a high placement record this year, earning glowing feedback from industry stalwarts. The collective effort of management, teaching and non-teaching staff, and students has been the backbone of this success — and it makes me immensely proud to lead this wonderful institution.',
                ],
                'profileDetails' => [
                    ['qualification' => 'Ph.D.', 'experience' => '20+ Yrs', 'affiliation' => 'Mumbai University, Maharashtra', 'displayOrder' => 1, 'isActive' => true],
                    ['qualification' => 'Principal', 'experience' => 'Academic', 'affiliation' => 'VCET Vasai', 'displayOrder' => 2, 'isActive' => true],
                    ['qualification' => 'Mentor', 'experience' => 'Leadership', 'affiliation' => 'Engineering Education', 'displayOrder' => 3, 'isActive' => true],
                ],
                'highlightsCards' => [
                    ['value' => 'Ph.D.', 'label' => 'Doctorate Holder', 'displayOrder' => 1, 'isActive' => true],
                    ['value' => '20+', 'label' => 'Years of Experience', 'displayOrder' => 2, 'isActive' => true],
                    ['value' => '3000+', 'label' => 'Students Guided', 'displayOrder' => 3, 'isActive' => true],
                    ['value' => 'NAAC B++', 'label' => 'Accredited Institution', 'displayOrder' => 4, 'isActive' => true],
                ],
                'updatedAt' => $now,
            ],
            'governing-council' => [
                'slug' => 'governing-council',
                'name' => 'Governing Council',
                'description' => 'Institutional board members and governance structure.',
                'chairman' => [
                    'role' => 'Chairman',
                    'name' => 'Sri. Vikas Vartak',
                    'description' => 'Chairman Vidyavardhini',
                    'displayOrder' => 1,
                    'isActive' => true,
                ],
                'councilMembers' => [
                    ['role' => 'Member', 'name' => 'Sri. M.N. alias Bhausaheb Mohol', 'description' => 'Industrialist', 'displayOrder' => 1, 'isActive' => true],
                    ['role' => 'Member', 'name' => 'Sri. Pandurang alias Babansheth Naik', 'description' => 'Educationist', 'displayOrder' => 2, 'isActive' => true],
                    ['role' => 'Member', 'name' => 'Sri. Hasmukh Shah', 'description' => 'Industrialist', 'displayOrder' => 3, 'isActive' => true],
                    ['role' => 'Member', 'name' => 'Sri. Madhurkar B. Parekh', 'description' => 'Industrialist, Chairman of Pidilite Industries', 'displayOrder' => 4, 'isActive' => true],
                    ['role' => 'Member', 'name' => 'Director of Technical Education (M.S.)', 'description' => 'Ex-Officio', 'displayOrder' => 5, 'isActive' => true],
                    ['role' => 'Member', 'name' => 'Nominee of the University', 'description' => 'Ex-Officio', 'displayOrder' => 6, 'isActive' => true],
                    ['role' => 'Member', 'name' => 'Director, WRO AICTE', 'description' => 'Ex-Officio', 'displayOrder' => 7, 'isActive' => true],
                    ['role' => 'Member', 'name' => 'Educationalist / Industrialist', 'description' => 'Nominated by AICTE', 'displayOrder' => 8, 'isActive' => true],
                    ['role' => 'Member Secretary', 'name' => 'Dr. Rakesh Himte', 'description' => 'Principal', 'displayOrder' => 9, 'isActive' => true],
                    ['role' => 'Member', 'name' => 'Dr. Uday Aswalekar', 'description' => 'Staff Representative, Professor - Mechanical Engg.', 'displayOrder' => 10, 'isActive' => true],
                    ['role' => 'Member', 'name' => 'Dr. Archana Ekbote', 'description' => 'Staff Representative, Assistant Professor - IT', 'displayOrder' => 11, 'isActive' => true],
                ],
                'updatedAt' => $now,
            ],
            'org-structure' => [
                'slug' => 'org-structure',
                'name' => 'Organizational Structure',
                'description' => 'Institutional hierarchy and reporting lines.',
                'orgIntro' => "The organizational framework of Vidyavardhini's College of Engineering and Technology.",
                'orgChartImage' => '/images/About Us/Organizational Structure/VCET_Organization-Structure.png',
                'orgNodes' => [
                    ['name' => 'Mr. Vikas Vartak', 'title' => 'Chairman', 'parent' => null, 'displayOrder' => 1, 'isActive' => true],
                    ['name' => 'Dr. Rakesh Himte', 'title' => 'Principal', 'parent' => 'Mr. Vikas Vartak', 'displayOrder' => 2, 'isActive' => true],
                    ['name' => 'Deans', 'title' => 'Academic & Administrative Deans', 'parent' => 'Dr. Rakesh Himte', 'displayOrder' => 3, 'isActive' => true],
                    ['name' => 'HODs', 'title' => 'Heads of Departments', 'parent' => 'Deans', 'displayOrder' => 4, 'isActive' => true],
                    ['name' => 'Faculty', 'title' => 'Teaching Staff', 'parent' => 'HODs', 'displayOrder' => 5, 'isActive' => true],
                ],
                'updatedAt' => $now,
            ],
            'administration' => [
                'slug' => 'administration',
                'name' => 'Administration',
                'description' => 'Key administrative officers and contacts.',
                'adminCards' => [
                    ['name' => 'Mr. Parag Patil', 'role' => 'Registrar', 'email' => 'registrar@vcet.edu.in', 'image' => '/images/About Us/Adiminsitration/Mr._Parag_Patil.jpg', 'displayOrder' => 1, 'isActive' => true],
                    ['name' => 'Prof. Vishal Pande', 'role' => 'Exam Incharge', 'email' => 'icexam_vcet@vcet.edu.in', 'image' => '/images/About Us/Adiminsitration/Prof._Vishal_Pande.jpg', 'displayOrder' => 2, 'isActive' => true],
                ],
                'updatedAt' => $now,
            ],
            'strategic-plan' => [
                'slug' => 'strategic-plan',
                'name' => 'Strategic Plan',
                'description' => 'Institutional strategic planning and development documents.',
                'documents' => [
                    ['label' => 'Strategic Plan 2025–2029', 'year' => '2025–2029', 'fileUrl' => null, 'fileName' => null, 'displayOrder' => 1, 'isActive' => true],
                    ['label' => 'Strategic Plan 2024–25', 'year' => '2024–25', 'fileUrl' => null, 'fileName' => null, 'displayOrder' => 2, 'isActive' => true],
                    ['label' => 'Strategic Plan 2023–24', 'year' => '2023–24', 'fileUrl' => null, 'fileName' => null, 'displayOrder' => 3, 'isActive' => true],
                    ['label' => 'Strategic Plan 2022–23', 'year' => '2022–23', 'fileUrl' => null, 'fileName' => null, 'displayOrder' => 4, 'isActive' => true],
                    ['label' => 'Strategic Plan 2021–22', 'year' => '2021–22', 'fileUrl' => null, 'fileName' => null, 'displayOrder' => 5, 'isActive' => true],
                    ['label' => 'Strategic Plan 2020–21', 'year' => '2020–21', 'fileUrl' => null, 'fileName' => null, 'displayOrder' => 6, 'isActive' => true],
                ],
                'updatedAt' => $now,
            ],
            'code-of-conduct' => [
                'slug' => 'code-of-conduct',
                'name' => 'Code of Conduct',
                'description' => 'Rules and professional ethics for stakeholders.',
                'conductSections' => [
                    [
                        'title' => 'Code of Conduct for Students',
                        'description' => 'Students are expected to maintain the highest standards of discipline and decorum on campus.',
                        'displayOrder' => 1,
                        'isActive' => true,
                        'rules' => [
                            ['title' => 'Discipline', 'description' => 'Students must adhere to all college rules and regulations. Any form of misconduct, vandalism, or disruption of academic activities is strictly prohibited.', 'displayOrder' => 1, 'isActive' => true],
                            ['title' => 'Dress Code', 'description' => 'Students are required to wear the prescribed college uniform on all working days. Identity cards must be displayed visibly at all times on campus.', 'displayOrder' => 2, 'isActive' => true],
                            ['title' => 'Attendance', 'description' => 'A minimum of 75% attendance is mandatory for all lectures, practicals, and tutorials. Students falling short of attendance requirements may be detained from examinations.', 'displayOrder' => 3, 'isActive' => true],
                            ['title' => 'Anti-Ragging', 'description' => 'Ragging in any form is a punishable offense under the Maharashtra Prohibition of Ragging Act. The college maintains zero tolerance towards ragging and strict action will be taken against offenders.', 'displayOrder' => 4, 'isActive' => true],
                        ],
                    ],
                    [
                        'title' => 'Code of Conduct for Faculty',
                        'description' => 'Faculty members are expected to uphold the values of academic integrity and professional excellence.',
                        'displayOrder' => 2,
                        'isActive' => true,
                        'rules' => [
                            ['title' => 'Professionalism', 'description' => 'Faculty members shall maintain professional conduct in all interactions with students, colleagues, and stakeholders. They should be punctual, well-prepared, and committed to delivering quality education.', 'displayOrder' => 1, 'isActive' => true],
                            ['title' => 'Academic Integrity', 'description' => 'Faculty must uphold the highest standards of academic honesty. They should encourage original thinking, provide fair and unbiased assessments, and maintain confidentiality of examination-related matters.', 'displayOrder' => 2, 'isActive' => true],
                            ['title' => 'Continuous Development', 'description' => 'Faculty are encouraged to pursue research, attend workshops, and stay updated with the latest advancements in their respective fields to enrich the learning experience.', 'displayOrder' => 3, 'isActive' => true],
                        ],
                    ],
                    [
                        'title' => 'Code of Conduct for Staff',
                        'description' => 'Non-teaching staff play a vital role in the smooth functioning of the institution.',
                        'displayOrder' => 3,
                        'isActive' => true,
                        'rules' => [
                            ['title' => 'Professional Behavior', 'description' => 'Staff members shall conduct themselves with courtesy and professionalism. They should be cooperative with students, faculty, and visitors, and carry out their duties responsibly.', 'displayOrder' => 1, 'isActive' => true],
                            ['title' => 'Integrity & Accountability', 'description' => 'All staff must maintain transparency in their work, handle institutional resources responsibly, and adhere to applicable rules, policies, and guidelines set by the administration.', 'displayOrder' => 2, 'isActive' => true],
                        ],
                    ],
                ],
                'updatedAt' => $now,
            ],
        ];
    }
}
