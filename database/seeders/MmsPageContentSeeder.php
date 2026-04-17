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

            'mms-about' => [
                'aboutMMS' => [
                    'description' => "The University of Mumbai offers a Master of Management Studies (MMS) program through its affiliated management institutes. The MMS program covers a wide range of subjects related to business and management, including finance, marketing, human resources, operations, strategy, and entrepreneurship. It aims to equip students with a solid foundation in these areas, enabling them to analyze complex business problems, make informed decisions, and effectively lead teams and organizations.\n\nMMS programs typically include a mix of classroom lectures, case studies, projects, internships, role plays, and experiential exercises, offering students hands-on experience and exposure to real-world business scenarios. The degree serves as a stepping stone for managerial roles in both corporate and entrepreneurial settings, offering opportunities for personal and professional growth.",
                    'image' => '/images/Departments/MMS(MBA)/About/About MMS/MMS_About_Visual_(img4.jpeg).jpeg',
                ],
                'principalDesk' => [
                    'message' => "At Vidyavardhini's College of Engineering & Technology, we are committed to shaping the future leaders of the business world through our distinguished MBA program. In today's dynamic global economy, the blend of engineering and management is vital. Our MBA program is designed to provide you with the skills and knowledge needed to excel in various managerial roles. You'll learn from industry leaders and engage in hands-on experiences through case studies, live projects, and internships.\n\nOur program stands out with its comprehensive curriculum, experienced faculty, and strong industry connections. We emphasize practical learning through case studies, live projects, internships, and interactions with industry leaders. Our state-of-the-art infrastructure and extensive library resources create an enriching environment for your academic and professional growth.\n\nAn MBA from Vidyavardhini's College of Engineering & Technology is more than a degree; it's a transformative journey. Our dedicated placement cells work tirelessly to connect you with top recruiters, ensuring you have access to outstanding final placements, internships, and live projects. This strong industry linkage guarantees that you can seamlessly transition from academic life to a successful professional career.",
                    'photo' => '/images/Departments/MMS(MBA)/About/Principal_s Desk/Principal_Photo.png',
                ],
                'hodDesk' => [
                    'message' => "The MMS department of our institute was established in the year 2023. Our primary aim is to serve our students with the utmost dedication and care, ensuring their success in both academic and professional realms. We are committed to providing a transformative educational experience that not only imparts essential business knowledge but also nurtures personal growth and development. Our faculty members are deeply invested in your journey, offering their expertise and support to guide you through every challenge and triumph.\n\nMoreover, we understand the aspirations and ambitions that have brought you here, and we are here to help you realize them. Whether through tailored career development initiatives, opportunities for experiential learning, or a supportive community that fosters collaboration and mutual growth, we are committed to empowering you to reach your fullest potential. Your success is our success, and we are honoured to embark on this journey with you, providing unwavering support and encouragement every step of the way.\n\nThe department proudly offers a vibrant range of activities designed to foster and nurture the business and professional acumen of its students. With an unwavering commitment to encouraging and supporting student involvement in various activities, including research paper writing, financial planning, and entrepreneurial pursuits, the department is dedicated to ensuring students gain skills that can be applied in their day-to-day lives through outcome-based learning methods.",
                    'photo' => '/images/Departments/MMS(MBA)/About/HOD_s Desk/HOD_photo.png',
                ],
                'faculty' => [
                    [
                        'name' => 'Dr. Shital Nishank Patil',
                        'designation' => 'Assistant Professor (Head of Department)',
                        'email' => 'shital.patil@vcet.edu.in',
                        'photo' => '/images/Departments/MMS(MBA)/About/MMS Faculty/Dr._Shital_Nishank_Patil.png',
                    ],
                    [
                        'name' => 'Mrs. Heleena Milton Alphanso',
                        'designation' => 'Assistant Professor',
                        'email' => 'helena.alphanso@vcet.edu.in',
                        'photo' => '/images/Departments/MMS(MBA)/About/MMS Faculty/Mrs._Heleena_Milton_Alphanso.jpg',
                    ],
                    [
                        'name' => 'Mrs. Candida Allan Gomes',
                        'designation' => 'Assistant Professor',
                        'email' => 'candida.gomes@vcet.edu.in',
                        'photo' => '/images/Departments/MMS(MBA)/About/MMS Faculty/Mrs._Candida_Allan_Gomes.jpg',
                    ],
                    [
                        'name' => 'Ms. Shruti Arekar',
                        'designation' => 'Assistant Professor',
                        'email' => 'shruti.arekar@vcet.edu.in',
                        'photo' => '/images/Departments/MMS(MBA)/About/MMS Faculty/Ms._Shruti_Arekar.jpg',
                    ],
                    [
                        'name' => 'Mrs. Manali Churi',
                        'designation' => 'Assistant Professor',
                        'email' => 'manali.churi@vcet.edu.in',
                        'photo' => '/images/Departments/MMS(MBA)/About/MMS Faculty/Mrs._Manali_Churi.jpg',
                    ],
                    [
                        'name' => 'Mr. Rowland Lopes',
                        'designation' => 'Assistant Professor',
                        'email' => 'rowland.lopes@vcet.edu.in',
                        'photo' => '/images/Departments/MMS(MBA)/About/MMS Faculty/Mr._Rowland_Lopes.png',
                    ],
                    [
                        'name' => 'Dr. Chandrashekhar Joshi',
                        'designation' => 'Assistant Professor',
                        'email' => 'dr.cvjoshi.vcet@gmail.com',
                        'photo' => '/images/Departments/MMS(MBA)/About/MMS Faculty/Dr.Chandrashekar_Joshi.jpg',
                    ],
                    [
                        'name' => 'Mr. Vishal Gangan',
                        'designation' => 'Assistant Professor',
                        'email' => 'vishal.gangan@vcet.edu.in',
                        'photo' => '/images/Departments/MMS(MBA)/About/MMS Faculty/Mr._Vishal_Gangan.png',
                    ],
                ],
                'dabMembers' => [
                    [
                        'srNo' => 1,
                        'name' => 'Dr. R.L. Himte',
                        'designation' => 'Principal',
                        'organization' => 'VCET, Vasai',
                        'role' => 'Principal',
                    ],
                    [
                        'srNo' => 2,
                        'name' => 'Dr. Shital Patil',
                        'designation' => 'HOD, MMS',
                        'organization' => 'VCET, Vasai',
                        'role' => 'Head of Department',
                    ],
                    [
                        'srNo' => 3,
                        'name' => 'Dr. Mamta Mishra',
                        'designation' => 'HOD, MBA',
                        'organization' => 'Sinhgad Institute of Management and Research, Pune',
                        'role' => 'Expert from Academia',
                    ],
                    [
                        'srNo' => 4,
                        'name' => 'Mr. Saurabh Oak',
                        'designation' => 'Vice President',
                        'organization' => 'J.P. Morgan Chase & Co.',
                        'role' => 'Industry Expert (Finance)',
                    ],
                    [
                        'srNo' => 5,
                        'name' => 'Mr. Ramesh Titre',
                        'designation' => 'Assistant Vice President HR',
                        'organization' => 'Parle Global Technologies Pvt. Ltd.',
                        'role' => 'Industry Expert (HR)',
                    ],
                    [
                        'srNo' => 6,
                        'name' => 'Mr. Gunpal Kharat',
                        'designation' => 'Retired as Account Manager',
                        'organization' => 'Jost Company, Wagle Estate',
                        'role' => 'Parent Representative',
                    ],
                    [
                        'srNo' => 7,
                        'name' => 'Mr. Yash Chaurasiya',
                        'designation' => 'FY Student',
                        'organization' => 'VCET, Vasai',
                        'role' => 'Student Representative',
                    ],
                    [
                        'srNo' => 8,
                        'name' => 'Ms. Candida Gomes',
                        'designation' => 'Assistant Professor, MMS',
                        'organization' => 'VCET, Vasai',
                        'role' => 'Member Secretary',
                    ],
                ],
                'updatedAt' => $now,
            ],

            'mms-admission' => [
                'eligibilityCriteria' => [
                    'generalPercentage' => '50%',
                    'reservedPercentage' => '45%',
                    'degreeRequirement' => 'Bachelor\'s Degree (Any Discipline)',
                    'entranceExams' => [
                        ['exam' => 'MAH-MBA/MMS-CET'],
                        ['exam' => 'CMAT'],
                        ['exam' => 'CAT'],
                        ['exam' => 'MAT'],
                        ['exam' => 'ATMA'],
                    ],
                ],
                'entranceExamination' => [
                    'primaryExam' => 'MAH-MBA/MMS-CET',
                    'alternativeExams' => [
                        ['exam' => 'CMAT'],
                        ['exam' => 'CAT'],
                        ['exam' => 'MAT'],
                        ['exam' => 'ATMA'],
                        ['exam' => 'XAT'],
                        ['exam' => 'GMAT'],
                    ],
                ],
                'eligibilityCertificates' => [
                    ['certificate' => 'Transfer Certificate from the last attended constituent college (University of Mumbai graduates).'],
                    ['certificate' => 'Provisional Eligibility Certificate from University of Mumbai (for other university graduates).'],
                    ['certificate' => 'Validity Certificate of the qualifying degree from the respective university.'],
                    ['certificate' => 'Undertakings/Affidavits listed in the admission form as prescribed by the institute.'],
                ],
                'universityLinks' => [
                    ['link' => 'University of Mumbai Admissions', 'url' => 'https://mu.ac.in/admission'],
                    ['link' => 'Maharashtra CET Cell', 'url' => 'https://cetcell.mahacet.org/'],
                ],
                'documentsRequired' => [
                    ['document' => 'CAP allotment letter'],
                    ['document' => 'MMS admission form printout'],
                    ['document' => 'SSC mark sheet'],
                    ['document' => 'HSC / Diploma mark sheet'],
                    ['document' => 'Graduation mark sheets and degree certificate'],
                    ['document' => 'Aadhaar card'],
                    ['document' => 'Domicile / nationality certificate'],
                    ['document' => 'Passport size photographs'],
                    ['document' => 'Caste and validity certificates (if applicable)'],
                    ['document' => 'Non-creamy layer / income certificate (if applicable)'],
                ],
                'feeSummary' => [
                    'description' => 'Fees are applicable as per FRA and institute circulars. Reserved category concessions apply based on valid supporting documents and prevailing government norms.',
                    'reference' => 'As per FRA circular and current admission notification.',
                ],
                'admissionPdf' => [
                    [
                        'label' => 'MMS Admission Documents and Fee Structure',
                        'url' => '/pdfs/Admission/DocumentsRequired/FIRST-YEAR-M.M.S-ADMISSION-2025-2026-CAP-DOCUMENTS-FEE-STRUCTURE(1).pdf',
                        'fileUrl' => '/pdfs/Admission/DocumentsRequired/FIRST-YEAR-M.M.S-ADMISSION-2025-2026-CAP-DOCUMENTS-FEE-STRUCTURE(1).pdf',
                    ],
                    [
                        'label' => 'MMS Cut-off Reference',
                        'url' => '/pdfs/Admission/Cut-off(25-26)/MMS-CUT-OFF-25-26-New.pdf',
                        'fileUrl' => '/pdfs/Admission/Cut-off(25-26)/MMS-CUT-OFF-25-26-New.pdf',
                    ],
                ],
                'updatedAt' => $now,
            ],

            'mms-experiential-learning' => [
                'rolePlay' => [
                    [
                        'label' => 'Role Play Session 01',
                        'image' => '/images/Departments/MMS(MBA)/Experential Learning/Role Play/Experential_Learning_-_Role_Play_IMG1.jpeg',
                    ],
                    [
                        'label' => 'Role Play Session 02',
                        'image' => '/images/Departments/MMS(MBA)/Experential Learning/Role Play/Experential_Learning_-_Role_Play_IMG2.jpeg',
                    ],
                ],
                'groupDiscussion' => [
                    [
                        'label' => 'Group Discussion 01',
                        'image' => '/images/Departments/MMS(MBA)/Experential Learning/Group Discussion/Experential_Learning_-_Group_Discussion_IMG1.jpeg',
                    ],
                    [
                        'label' => 'Group Discussion 02',
                        'image' => '/images/Departments/MMS(MBA)/Experential Learning/Group Discussion/Experential_Learning_-_Group_Discussion_IMG2.jpeg',
                    ],
                ],
                'entrepreneurialDrive' => [
                    [
                        'label' => 'Entrepreneurial Activity 01',
                        'image' => '/images/Departments/MMS(MBA)/Experential Learning/ENTERPRENEURIAL DRIVE/Experential_Learning_-_Entrepreneurial_Drive_IMG_1.jpg',
                    ],
                    [
                        'label' => 'Entrepreneurial Activity 02',
                        'image' => '/images/Departments/MMS(MBA)/Experential Learning/ENTERPRENEURIAL DRIVE/Experential_Learning_-_Entrepreneurial_Drive_IMG_2.jpg',
                    ],
                ],
                'financialLiteracy' => [
                    [
                        'label' => 'Financial Literacy Program 01',
                        'image' => '/images/Departments/MMS(MBA)/Experential Learning/FINANCIAL LITERARCY PROGRAM/Experential_Learning_-_Financial_Literarcy_Program_IMG_1.jpeg',
                    ],
                    [
                        'label' => 'Financial Literacy Program 02',
                        'image' => '/images/Departments/MMS(MBA)/Experential Learning/FINANCIAL LITERARCY PROGRAM/Experential_Learning_-_Financial_LIterarcy_Program_IMG_2.jpeg',
                    ],
                ],
                'nescoVisit' => [
                    [
                        'label' => 'NESCO Visit 01',
                        'image' => '/images/Departments/MMS(MBA)/Experential Learning/NESCO Bombay Exhibition Centre/Experential_Learning_-_NESCO_Bombay_Exhibition_Centre_IMG1.jpeg',
                    ],
                    [
                        'label' => 'NESCO Visit 02',
                        'image' => '/images/Departments/MMS(MBA)/Experential Learning/NESCO Bombay Exhibition Centre/Experential_Learning_-_NESCO_Bombay_Exhibition_Centre_IMG2.jpeg',
                    ],
                ],
                'modelMaking' => [
                    [
                        'label' => '3D Model Presentation 01',
                        'image' => '/images/Departments/MMS(MBA)/Experential Learning/3D MODEL MAKING PRESENTATION/Experential_Learning_-_3D_Model_Making_IMG1.jpeg',
                    ],
                    [
                        'label' => '3D Model Presentation 02',
                        'image' => '/images/Departments/MMS(MBA)/Experential Learning/3D MODEL MAKING PRESENTATION/Experential_Learning_-_3D_Model_Making_IMG2.jpeg',
                    ],
                    [
                        'label' => '3D Model Presentation 03',
                        'image' => '/images/Departments/MMS(MBA)/Experential Learning/3D MODEL MAKING PRESENTATION/Experential_Learning_-_3D_Model_Making_IMG3.jpeg',
                    ],
                    [
                        'label' => '3D Model Presentation 04',
                        'image' => '/images/Departments/MMS(MBA)/Experential Learning/3D MODEL MAKING PRESENTATION/Experential_Learning_-_3D_Model_Making_IMG4.jpeg',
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
