<?php

namespace Database\Seeders;

use App\Models\PageData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class ResearchPageContentSeeder extends Seeder
{
    public function run(): void
    {
        $sections = $this->sections();

        foreach ($sections as $slug => $data) {
            PageData::query()->updateOrCreate(
                ['slug' => "research/{$slug}"],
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
            'research-intro' => [
                'slug' => 'research-intro',
                'name' => 'Research Introduction',
                'description' => 'Institutional R&D Hub and PhD datasets.',
                'hubCards' => [
                    [
                        'title' => 'Project Initiation',
                        'description' => 'Providing the motivation for undergoing research projects and building awareness about the latest developments in various fields.',
                    ],
                    [
                        'title' => 'Industry & Peer Engagement',
                        'description' => 'Facilitating interactive sessions with industry experts and managing communications for R&D networking.',
                    ],
                    [
                        'title' => 'Showcasing Work',
                        'description' => 'Organizing project exhibitions and competitions and assisting with research presentations and publications.',
                    ],
                    [
                        'title' => 'Legal & Protection',
                        'description' => 'Handling the administrative side of intellectual property, specifically patents and copyrights.',
                    ],
                ],
                'objectives' => [
                    'Motivate Faculty members to undergo research projects sponsored by agencies such as AICTE, DST, University of Mumbai, industries etc.',
                    'Create awareness among students about research practices in different domains and related methodology.',
                    'Guide faculty and students for publications of their research work in referred journals, renowned conferences, book chapters and IPR protection.',
                    'Addition to the infrastructure of the institute through acquisition of modern equipment for research projects.',
                ],
                'phdPursuing' => [
                    ['department' => 'Mechanical Engineering', 'count' => 10],
                    ['department' => 'Information Technology', 'count' => 5],
                    ['department' => 'Computer Engineering', 'count' => 5],
                    ['department' => 'First Year', 'count' => 5],
                    ['department' => 'Electronics & Tele-Communication', 'count' => 4],
                    ['department' => 'CSEDS', 'count' => 3],
                    ['department' => 'AIDS', 'count' => 2],
                    ['department' => 'Civil Engineering', 'count' => 2],
                    ['department' => 'MMS', 'count' => 1],
                ],
                'phdHolders' => [
                    ['department' => 'Computer Engineering', 'count' => 4],
                    ['department' => 'Information Technology', 'count' => 4],
                    ['department' => 'Mechanical Engineering', 'count' => 3],
                    ['department' => 'Electronics & Tele-Communication', 'count' => 3],
                    ['department' => 'Civil Engineering', 'count' => 3],
                    ['department' => 'First Year', 'count' => 2],
                    ['department' => 'AIDS', 'count' => 1],
                ],
                'dean' => [
                    'name' => 'Dr. Ashish J. Chaudhari',
                    'designation' => 'Associate Professor, Mechanical Engineering',
                    'researchInterest' => 'I.C. Engine Combustion, Novel VCR Mechanism, Renewable Fuels, Solar Energy Capture Using Natural Resources',
                    'imageUrl' => '/images/Research/Introduction/Dr.-ASHISH-CHAUDHARI.jpg',
                ],
                'quickLinks' => [
                    ['label' => 'Funded Research', 'url' => '/funded-research'],
                    ['label' => 'Publications', 'url' => '/publications'],
                    ['label' => 'Patents', 'url' => '/patents'],
                    ['label' => 'Research Facilities', 'url' => '/research-facility'],
                    ['label' => 'Research Conventions', 'url' => '/research-conventions'],
                    ['label' => 'Research Policy', 'url' => '/research-policy'],
                ],
                'updatedAt' => $now,
            ],

            'funded-research' => [
                'slug' => 'funded-research',
                'name' => 'Funded Research',
                'description' => 'External funding records and reports.',
                'funding' => [
                    ['year' => '2013-14', 'amount' => '0.45'],
                    ['year' => '2014-15', 'amount' => '0.75'],
                    ['year' => '2015-16', 'amount' => '25.22'],
                    ['year' => '2016-17', 'amount' => '0.85'],
                    ['year' => '2017-18', 'amount' => '0.60'],
                    ['year' => '2018-19', 'amount' => '1.64'],
                    ['year' => '2019-20', 'amount' => '2.10'],
                    ['year' => '2021-22', 'amount' => '13.84'],
                    ['year' => '2022-23', 'amount' => '4.06'],
                ],
                'fundingReport' => [
                    'label' => 'Detailed Research Funding Report',
                    'url' => 'https://vcet.edu.in/wp-content/uploads/2024/06/RESEARCH-FUNDING1.pdf',
                    'fileUrl' => null,
                    'fileName' => null,
                ],
                'updatedAt' => $now,
            ],

            'publications' => [
                'slug' => 'publications',
                'name' => 'Publications',
                'description' => 'Books, Journals, and Conference papers.',
                'books' => [
                    ['year' => '2014-15', 'count' => '1'],
                    ['year' => '2017-18', 'count' => '1'],
                    ['year' => '2018-19', 'count' => '4'],
                    ['year' => '2019-20', 'count' => '2'],
                    ['year' => '2020-21', 'count' => '5'],
                    ['year' => '2021-22', 'count' => '11'],
                    ['year' => '2022-23', 'count' => '24'],
                ],
                'journals' => [
                    ['year' => '2023', 'journalCount' => '6', 'conferenceCount' => '47'],
                    ['year' => '2022', 'journalCount' => '15', 'conferenceCount' => '18'],
                    ['year' => '2021', 'journalCount' => '9', 'conferenceCount' => '26'],
                    ['year' => '2020', 'journalCount' => '3', 'conferenceCount' => '113'],
                    ['year' => '2019', 'journalCount' => '20', 'conferenceCount' => '15'],
                ],
                'publicationPdfs' => [
                    ['label' => 'Books & Chapters Published', 'url' => 'https://vcet.edu.in/wp-content/uploads/2024/06/BOOKS-PUBLISHED1.pdf', 'fileUrl' => null, 'fileName' => null],
                    ['label' => 'Conference Publications', 'url' => 'https://vcet.edu.in/wp-content/uploads/2024/04/CONFERENCE-PUBLICATIONS-R1.pdf', 'fileUrl' => null, 'fileName' => null],
                    ['label' => 'Journal Paper Publication', 'url' => 'https://vcet.edu.in/wp-content/uploads/2024/04/JOURNAL-PAPER-PUBLICATION.pdf', 'fileUrl' => null, 'fileName' => null],
                ],
                'updatedAt' => $now,
            ],

            'patents' => [
                'slug' => 'patents',
                'name' => 'Patents',
                'description' => 'Intellectual property and patent records.',
                'patents' => [
                    ['sno' => '1', 'department' => 'Computer Engineering', 'names' => 'Mr. Anil Hingmire', 'title' => 'Method for Human Product Interaction System Using Graphical Code for Customer Retention', 'office' => 'Indian Patent Office', 'year' => '2023', 'appNo' => '202221018013', 'status' => 'Published in Journal'],
                    ['sno' => '2', 'department' => 'Electronics & Telecomm / Mechanical Engineering', 'names' => 'Dr. Sunayana Jadhav & Mr. Sanjay Loha', 'title' => 'Smart Saline Assistance System', 'office' => 'Indian Patent Office', 'year' => '2023', 'appNo' => '202321042351', 'status' => 'Published'],
                    ['sno' => '3', 'department' => 'Computer Engineering', 'names' => 'Dr. Dinesh Patil', 'title' => 'A Novel Approach to Detect Malicious Insider', 'office' => 'Indian Patent Office', 'year' => '2023', 'appNo' => '202321026779', 'status' => 'Published'],
                    ['sno' => '4', 'department' => 'Computer Science Engg. & Data Science', 'names' => 'Mr. Yogesh Pingle', 'title' => 'Musical Medical Illness Healing Electronic Devices', 'office' => 'Indian Patent Office', 'year' => '2023', 'appNo' => '202321077307', 'status' => 'Published'],
                    ['sno' => '5', 'department' => 'Artificial Intelligence & Data Science', 'names' => 'Mr. Tatwadarshi P. Nagarhalli', 'title' => 'A Novel Approach for Developing a Question Answering System', 'office' => 'Indian Patent Office', 'year' => '2023', 'appNo' => '202221039047A', 'status' => 'Published'],
                    ['sno' => '6', 'department' => 'Computer Engineering', 'names' => 'Dr. Amruta Mhatre', 'title' => 'Approach for Object Tracking Using Neural Networks in a Real Time Environment', 'office' => 'Indian Patent Office', 'year' => '2023', 'appNo' => '202311076533', 'status' => 'Published'],
                    ['sno' => '7', 'department' => 'Information Technology', 'names' => 'Mrs. Vaishali Shirsath', 'title' => 'ML Based Robot for Industry Application', 'office' => 'Indian Patent Office', 'year' => '2023', 'appNo' => '394779-001', 'status' => 'Published in Journal No. 44/2023'],
                    ['sno' => '8', 'department' => 'Computer Engineering', 'names' => 'Mr. Sunil Katkar', 'title' => 'A Machine Learning Model for Providing Recommendation on Mental Condition Based on Real Time Data', 'office' => 'Indian Patent Office', 'year' => '2022', 'appNo' => '202221051148A', 'status' => 'Published'],
                    ['sno' => '9', 'department' => 'Computer Engineering', 'names' => 'Mr. Sunil Katkar', 'title' => 'An IoT Based Secured Automatic Payroll System Using Double Factor Authentication', 'office' => 'Indian Patent Office', 'year' => '2022', 'appNo' => '202221017078', 'status' => 'Published'],
                    ['sno' => '10', 'department' => 'Information Technology', 'names' => 'Mr. Sainath Patil', 'title' => 'A Shortest Path Finding System to Eliminate the Network Overhead During the Communication', 'office' => 'German Patent', 'year' => '2022', 'appNo' => 'DE-20 2022 106 165 U1', 'status' => 'Published'],
                    ['sno' => '11', 'department' => 'Computer Engineering', 'names' => 'Mr. Anil Hingmire', 'title' => 'Intelligent AI and IoT Based Energy Management System Architecture for Smart Grid Technology', 'office' => 'Canadian Intellectual Property Office', 'year' => '2021', 'appNo' => '202141041761', 'status' => 'Published'],
                    ['sno' => '12', 'department' => 'Information Technology', 'names' => 'Mr. Yogesh Pingle', 'title' => 'Intelligent Wearable Sweat Sensor Based Device for Monitoring and Recommending Personal Physical Fitness', 'office' => 'Indian Patent Office', 'year' => '2021', 'appNo' => '202111032293A', 'status' => 'Published in Journal'],
                    ['sno' => '13', 'department' => 'Computer Engineering', 'names' => 'Mr. Tatwadarshi P. Nagarhalli', 'title' => 'A System for Hindi Text Steganography Using Enhanced Vedic Numeric Code', 'office' => 'Indian Patent Office', 'year' => '2016', 'appNo' => '201621022081A', 'status' => 'Published'],
                ],
                'patentYears' => ['2023', '2022', '2021', '2016'],
                'updatedAt' => $now,
            ],

            'consultancy' => [
                'slug' => 'consultancy',
                'name' => 'Consultancy Projects',
                'description' => 'Industry projects and revenue datasets.',
                'consultancyRevenue' => [
                    ['year' => "'16-17", 'value' => '0.88', 'note' => ''],
                    ['year' => "'17-18", 'value' => '0.35', 'note' => ''],
                    ['year' => "'18-19", 'value' => '0.35', 'note' => ''],
                    ['year' => "'19-20", 'value' => '0.71', 'note' => ''],
                    ['year' => "'20-21", 'value' => '0.32', 'note' => 'Lowest'],
                    ['year' => "'21-22", 'value' => '2.72', 'note' => 'Peak'],
                    ['year' => "'22-23", 'value' => '2.28', 'note' => ''],
                    ['year' => "'23-24", 'value' => '0.66', 'note' => ''],
                ],
                'consultancyReport' => [
                    'label' => 'Consultancy Projects Report',
                    'url' => 'https://vcet.edu.in/wp-content/uploads/2024/06/CONSULTANCY-PROJECTS-revised.pdf',
                    'fileUrl' => null,
                    'fileName' => null,
                ],
                'industryPartners' => [
                    ['name' => 'Arihant / Playtime', 'tagline' => 'Playground & Water Park Equipment Provider', 'description' => 'Consultancy for design, safety evaluation, and quality assurance of recreational playground and water park equipment.', 'tags' => ['Playground', 'Water Park', 'Equipment'], 'imageUrl' => '/images/Research/Consultancy Projects/Arihant - Playtime/Arihant_Playtime_.jpg'],
                    ['name' => 'Synergy', 'tagline' => '"Together We Achieve More"', 'description' => 'Collaborative industrial solutions leveraging VCET faculty expertise for integrated engineering and project management outcomes.', 'tags' => ['Collaboration', 'Integration', 'Solutions'], 'imageUrl' => null],
                    ['name' => 'Tata Memorial Hospital', 'tagline' => 'Service · Research · Education', 'description' => 'Premier cancer treatment and research institution in Mumbai. Consultancy spanning medical engineering, biomedical devices, and healthcare research.', 'tags' => ['Cancer Research', 'Healthcare', 'Biomedical'], 'imageUrl' => '/images/Research/Consultancy Projects/Tata Memorial Hospital/Tata_Memorial_Hospital.png'],
                    ['name' => 'Achievo', 'tagline' => '"Creative Solutions Beyond Imagination"', 'description' => 'Technology-driven consultancy enabling innovative product design, rapid prototyping, and engineering breakthroughs.', 'tags' => ['Innovation', 'Product Design', 'Technology'], 'imageUrl' => '/images/Research/Consultancy Projects/Achievo/Achievo.jpg'],
                    ['name' => 'Funplay', 'tagline' => 'Innovation · Safety · Speed', 'description' => 'Next-generation recreational and entertainment solutions engineered with a focus on innovation, structural safety, and performance.', 'tags' => ['Innovation', 'Safety', 'Speed'], 'imageUrl' => '/images/Research/Consultancy Projects/Funplay/Funplay.jpg'],
                    ['name' => 'Abhinandan Industries', 'tagline' => 'Geometric Precision, Engineered Excellence', 'description' => 'Industrial manufacturing partner identifiable by its geometric, circular orange-and-grey icon — symbolising precision and reliability.', 'tags' => ['Industrial', 'Engineering', 'Manufacturing'], 'imageUrl' => '/images/Research/Consultancy Projects/Abhinandan Industries/Abhinandan_Industries.jpg'],
                    ['name' => 'ARS Energy Auditors', 'tagline' => 'Energy Audits & Efficiency Specialists', 'description' => 'Comprehensive energy audit consultancy helping industries quantify consumption, reduce waste, and significantly improve operational efficiency.', 'tags' => ['Energy Audit', 'Efficiency', 'Sustainability'], 'imageUrl' => '/images/Research/Consultancy Projects/ARS Energy Auditors/ARS_Energy_Auditors.jpg'],
                    ['name' => 'Sridevi', 'tagline' => 'Block. Bold. Green.', 'description' => 'Business consulting partner recognised by its distinctive green block-style graphic logo, reflecting structured and sustainable business practices.', 'tags' => ['Sustainability', 'Brand', 'Consulting'], 'imageUrl' => null],
                    ['name' => 'Parle / One Roof Solution', 'tagline' => 'Pharma · Food & Beverages · Cosmetics', 'description' => 'Integrated consultancy for the fast-moving consumer goods sector, spanning pharmaceutical manufacturing, food & beverages, and cosmetics.', 'tags' => ['Pharma', 'Food & Beverages', 'Cosmetics'], 'imageUrl' => '/images/Research/Consultancy Projects/Parle - One Roof Solution/Parle_One_Roof.jpg'],
                ],
                'updatedAt' => $now,
            ],

            'research-facility' => [
                'slug' => 'research-facility',
                'name' => 'Research Facility',
                'description' => 'Infrastructure and specialized R&D labs.',
                'facilities' => [
                    [
                        'title' => 'Computational Facility',
                        'description' => 'Licensed simulation and design platforms such as ANSYS, MATLAB, SolidWorks, and COMSOL are used for analysis, modeling, and problem-solving across engineering domains.',
                        'imageUrl' => '/images/Research/Research Faculity/research-faculity3.jpg',
                    ],
                    [
                        'title' => 'Experimental Research Setups',
                        'description' => 'The department supports hands-on experimentation through facilities including subsonic wind tunnel testing, bomb calorimeter, optical microscope, rotor bench, VCR bench, and CNG test bench.',
                        'imageUrl' => '/images/Research/Research Faculity/research-faculity2.jpg',
                    ],
                    [
                        'title' => 'Research and Innovation Outcomes',
                        'description' => 'Student and faculty teams regularly present project outcomes in competitions such as Avishkar, with participations, rankings, and award-winning prototypes demonstrating applied research impact.',
                        'imageUrl' => '/images/Research/Research Faculity/research-facility1.png',
                    ],
                ],
                'updatedAt' => $now,
            ],

            'research-conventions' => [
                'slug' => 'research-conventions',
                'name' => 'Research Conventions',
                'description' => 'Convention PDFs and related resources.',
                'documents' => [
                    [
                        'title' => 'Research Convention',
                        'label' => 'Research Convention',
                        'url' => 'https://vcet.edu.in/wp-content/uploads/2024/06/RESEARCH-CONVENTION.pdf',
                        'fileUrl' => null,
                        'fileName' => null,
                    ],
                ],
                'updatedAt' => $now,
            ],

            'research-policy' => [
                'slug' => 'research-policy',
                'name' => 'Research Policy',
                'description' => 'Institutional policy documents.',
                'documents' => [
                    [
                        'title' => 'Institute Research Policy',
                        'label' => 'Institute Research Policy',
                        'url' => 'https://drive.google.com/file/d/160Om5AFj-iAl3W6KObFGCwWHgs7nAWzh/view',
                        'fileUrl' => null,
                        'fileName' => null,
                    ],
                ],
                'updatedAt' => $now,
            ],

            'iic' => [
                'slug' => 'iic',
                'name' => 'IIC',
                'description' => 'Innovation cell achievements and reports.',
                'iicAchievementsDetailed' => [
                    ['title' => 'IIC Achievement 1', 'imageUrl' => '/images/Research/IIC/IIC-achievement1-1024x576.jpg'],
                    ['title' => 'IIC Achievement 2', 'imageUrl' => '/images/Research/IIC/IIC-achievement2-1024x576.jpg'],
                ],
                'iicGalleryDetailed' => array_map(
                    static fn (int $i): array => ['label' => 'IIC Gallery '.str_pad((string) $i, 2, '0', STR_PAD_LEFT), 'imageUrl' => null],
                    range(1, 10)
                ),
                'iicCommitteeGroups' => [
                    'staff' => [
                        ['left' => 'President', 'right' => 'Dr. Ashish J. Chaudhari'],
                        ['left' => 'Vice President', 'right' => 'Mr. Abhimanyu Raja, Director, M/s. Janyu-Tech Technologies, Vasai'],
                        ['left' => 'Convenor', 'right' => 'Dr. Madhavi Waghmare'],
                        ['left' => 'Innovation Activity Coordinator', 'right' => 'Mr. Viren Chandanshive'],
                        ['left' => 'Start-up Activity Coordinator', 'right' => 'Mr. Swapnil Mane'],
                        ['left' => 'Internship Coordinator', 'right' => 'Mr. Sanket Patil'],
                        ['left' => 'IPR Activity Coordinator', 'right' => 'Mr. Vinay D. Patel'],
                        ['left' => 'Social Media Coordinator', 'right' => 'Ms. Shaista Khan'],
                        ['left' => 'ARIIA Coordinator (Optional) / NIRF Coordinator (Optional)', 'right' => 'Dr. Ashish Chaudhari'],
                        ['left' => 'Members (Faculty)', 'right' => 'Mr. Yogesh Pingle; Mrs. Poonam Surange, Counselling Psychologist'],
                    ],
                    'expert' => [
                        ['left' => 'IP Expert/Patent Expert', 'right' => 'Mr. Parvez Kudrolli, IPR Attorney, Khurana and Khurana IPR Advocates, Mumbai'],
                        ['left' => 'Start-up / Alumni Entrepreneur', 'right' => 'Mr. Hemant Isai, M/s. Genesis Engineering Solutions Pvt. Ltd., Vasai'],
                        ['left' => 'Expert from nearby Industry / Industry Association / Ecosystem Enablers', 'right' => "Mr. Shirish Nadkarni, General Manager, D'Decor Home Fabrics Pvt. Ltd., Tarapur Boisar"],
                        ['left' => 'FI/Bank/Investor/Angel Investor/VC', 'right' => 'Mr. Gaurav Mishra, Navyuvak Entrepreneurs, Goregaon Mumbai'],
                        ['left' => 'Nearby Incubation Centre', 'right' => "Mr. Aadesh Suryarao, CEO, MUIDEAS (University of Mumbai's Incubation Centre), University of Mumbai"],
                    ],
                    'support' => [
                        ['left' => 'Mr. Nilesh Patil', 'right' => 'Internet Centre'],
                        ['left' => 'Mr. Kalpak Patil', 'right' => 'I.T.'],
                        ['left' => 'Mr. Sashikant Patil', 'right' => 'Mech'],
                    ],
                    'student' => [
                        ['left' => 'Innovation Coordinator', 'right' => 'Deeksha Shetty'],
                        ['left' => 'Start-up Coordinator', 'right' => 'Gaurang Thakur'],
                        ['left' => 'Internship Coordinator', 'right' => 'Kimaya Salunkhe'],
                        ['left' => 'IPR Coordinator', 'right' => 'Prerna Kasar'],
                        ['left' => 'Social Media Coordinator', 'right' => 'Aditya Kute'],
                        ['left' => 'General Members', 'right' => 'Deepkumar Patel; Tanushka Gavit; Dikshant Suwa; Bikash Ghadei; Aarsh Thakur; Akshay Jadhav; Vishal Dhinde; Dhruv Purav; Sairaj Varavdekar; Dhruvit Chaudhari; Pranav Patil; Shravani Vartak; Mitali Salve; Pallavi Thakur; Nidhy Dhanal Chaudhari; Sahil G; Pooja Chafekar; Krutarth Deshpande; Arya Redji; Nisha; Anant Rai; Pooja Gupta; Omkar Bhoir; Parth Salvi; Raja Shah; Amit Bansod; Paresh Patil; Mayur Patil; Vignesh Parab; Aditya Jadhav; Om Kamat; Aftab Amiruddin Dafedar; Rohan Patil; Sahil Shah; Tanmay Narkar; Atulkumar Yadav; Vedant Salvi; Chaitanya Suryavanshi; Kaiwalya Rane; Vivek Yadav; Niraj Yadav; Anil Yadav; Vedant Ghanekar; Yash Negi; Ramprasad Dutta; Jayesh Bhagat; Sunny Gupta; Harsh Chandaliya; Shruti Manjrekar; Manoj Nivate; Shweta Desai'],
                    ],
                ],
                'iicReportsDetailed' => [
                    ['label' => '2022-2023', 'url' => 'https://vcet.edu.in/wp-content/uploads/2024/07/IIC-REPORT5.0_22-23-_final.pdf', 'fileUrl' => null, 'fileName' => null],
                    ['label' => '2020-2021', 'url' => 'https://vcet.edu.in/wp-content/uploads/2024/07/IIC-Annual-Report-2020-21.pdf', 'fileUrl' => null, 'fileName' => null],
                ],
                'updatedAt' => $now,
            ],

            'nirf' => [
                'slug' => 'nirf',
                'name' => 'NIRF',
                'description' => 'NIRF ranking documents.',
                'nirfCards' => [
                    ['title' => 'NIRF 2025 Engineering - VCET', 'year' => '2025', 'note' => 'Engineering category PDF', 'url' => 'https://vcet.edu.in/wp-content/uploads/2025/02/NIRF2025_ENGINEERING_VCET.pdf', 'fileUrl' => null, 'fileName' => null],
                    ['title' => 'NIRF 2025 Management - VCET', 'year' => '2025', 'note' => 'Management category PDF', 'url' => 'https://vcet.edu.in/wp-content/uploads/2025/02/NIRF_2025_MANAGEMENT_VCET.pdf', 'fileUrl' => null, 'fileName' => null],
                    ['title' => 'NIRF 2025 Overall - VCET', 'year' => '2025', 'note' => 'Overall category PDF', 'url' => 'https://vcet.edu.in/wp-content/uploads/2025/02/NIRF2025_Overall_VCET.pdf', 'fileUrl' => null, 'fileName' => null],
                ],
                'updatedAt' => $now,
            ],

            'downloads' => [
                'slug' => 'downloads',
                'name' => 'Downloads',
                'description' => 'Research-related downloadable forms and links.',
                'topButtons' => [
                    ['label' => 'Form for research recommendation', 'url' => 'https://docs.google.com/document/d/1RqHvcqpi9CVdeQrYhDnDpt5BEEAOqR6x/view'],
                    ['label' => 'Form for Institute Research Funding Proposal', 'url' => 'https://docs.google.com/document/d/1em4Az-lpgdJsC0vCvbI5-CkytCz-pxuF/view'],
                ],
                'leftLinks' => [
                    ['label' => 'UGC Care Journal List', 'url' => 'https://drive.google.com/drive/folders/1PjJa_YPNtCHLhfRLkJb5YzbW9p6j7Nwe?usp=sharing'],
                    ['label' => 'Elsevier Journal Finder Link', 'url' => 'https://journalfinder.elsevier.com/'],
                    ['label' => 'Springer Journal Suggester Link', 'url' => 'https://journalsuggester.springer.com/'],
                    ['label' => 'IEEE Journal Recommender Link', 'url' => 'https://publication-recommender.ieee.org/home'],
                    ['label' => 'Taylor and Francis Journal Suggester Link', 'url' => 'https://authorservices.taylorandfrancis.com/publishing-your-research/choosing-a-journal/journal-suggester/'],
                    ['label' => 'Wiley Journal Finder Link', 'url' => 'https://journalfinder.wiley.com/search?type=match'],
                ],
                'rightLinks' => [
                    ['label' => 'UGC Care Journal List', 'url' => 'https://drive.google.com/drive/folders/1PjJa_YPNtCHLhfRLkJb5YzbW9p6j7Nwe?usp=sharing'],
                    ['label' => 'Sage Research Methods', 'url' => 'http://methods.sagepub.com/'],
                    ['label' => 'IIT Bombay Digital Library for Reference', 'url' => 'http://dspace.library.iitb.ac.in/jspui/'],
                    ['label' => 'IIT Guwahati Digital Library for Reference', 'url' => 'http://gyan.iitg.ernet.in/handle/123456789/20'],
                    ['label' => 'Shodh Sindhu Mumbai University Finder', 'url' => 'https://ess.inflibnet.ac.in/eres.php?memID=44'],
                    ['label' => 'E-THESIS Finder', 'url' => 'https://shodhganga.inflibnet.ac.in/'],
                ],
                'updatedAt' => $now,
            ],
        ];
    }
}
