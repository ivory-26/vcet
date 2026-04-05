<?php

namespace Database\Seeders;

use App\Models\PageData;
use Illuminate\Database\Seeder;

class CommitteePageContentSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            'committees/cdc' => [
                'slug' => 'cdc',
                'name' => 'College Development Committee',
                'responsibilities' => [
                    "Prepare the institute's overall teaching programme or academic calendar in alignment with institutional priorities and quality benchmarks.",
                    'Recommend management-approved add-on modules and strategic initiatives in coordination with departments for sustained growth.',
                    'Prepare and recommend the financial budget for academics, administration, infrastructure, and student welfare for approval.',
                    'Review reports of institutional committees every six months and propose corrective actions to improve effectiveness.',
                    'Monitor student and staff welfare initiatives, discipline, and governance-linked activities to maintain institutional harmony.',
                    'Review IQAC outcomes and recommend actionable improvements for quality enhancement and compliance readiness.',
                ],
                'members' => [
                    ['post' => 'Chairman', 'name' => 'Shri. Vikas Vartak'],
                    ['post' => 'Secretary', 'name' => 'Shri. M. N. Mohol'],
                    ['post' => 'Member', 'name' => 'Shri. Hasmukhbhai Shah'],
                    ['post' => 'Member', 'name' => 'Shri. Babansheth Naik'],
                    ['post' => 'Member', 'name' => 'Shri. Amit Vartak'],
                    ['post' => 'Member', 'name' => 'Dr. Thaksen Parvat'],
                    ['post' => 'IQAC Coordinator', 'name' => 'Dr. Megha Trivedi'],
                    ['post' => 'Member (Alumni Nominee)', 'name' => 'Ms. Aishwarya Mohol'],
                    ['post' => 'Member (Teacher Representative)', 'name' => 'Dr. Amrita Ruperee'],
                    ['post' => 'Member Secretary', 'name' => 'Dr. Rakesh Himte'],
                ],
            ],
            'committees/iqac' => [
                'slug' => 'iqac',
                'name' => 'IQAC',
                'objectives' => [
                    'Develop a conscious, consistent, and catalytic system to improve academic and administrative performance across all functions.',
                    'Institutionalize quality culture through best practices, systematic review mechanisms, and evidence-driven improvements.',
                ],
                'members' => [
                    ['name' => 'Dr. Rakesh Himte, Principal', 'designation' => 'Chairperson'],
                    ['name' => 'Dr. Megha Trivedi', 'designation' => 'Co-ordinator'],
                    ['name' => 'Mr. Pushkaraj Vartak', 'designation' => 'Member'],
                    ['name' => 'Mr. Atin Shah', 'designation' => 'Member'],
                    ['name' => 'Mr. Amit Vartak', 'designation' => 'Member'],
                    ['name' => 'Dr. Sangeeta Joshi', 'designation' => 'Member'],
                    ['name' => 'Dr. R.R. Sedamkar', 'designation' => 'Member'],
                    ['name' => 'Dr. Vikas Gupta', 'designation' => 'Member'],
                    ['name' => 'Dr. Uday Aswalekar', 'designation' => 'Member'],
                    ['name' => 'Dr. Ajay Radke', 'designation' => 'Member'],
                ],
                'reports' => [
                    ['year' => '2022-23', 'fileName' => 'AQAR_2022-23.pdf', 'fileUrl' => 'https://vcet.edu.in/wp-content/uploads/2024/05/AQAR_2022-23.pdf'],
                    ['year' => '2021-22', 'fileName' => 'AQAR_2021-22.pdf', 'fileUrl' => 'https://vcet.edu.in/wp-content/uploads/2023/06/AQAR_2021-22.pdf'],
                    ['year' => '2020-21', 'fileName' => 'AQAR_2020-21.pdf', 'fileUrl' => 'https://vcet.edu.in/wp-content/uploads/2023/05/AQAR_2020-21.pdf'],
                    ['year' => '2019-20', 'fileName' => 'AQAR_2019-20.pdf', 'fileUrl' => 'https://vcet.edu.in/wp-content/uploads/2022/03/AQAR_2019-20.pdf'],
                    ['year' => '2018-19', 'fileName' => 'AQAR_2018-19.pdf', 'fileUrl' => 'https://vcet.edu.in/wp-content/uploads/2022/03/AQAR_2018-19.pdf'],
                ],
                'momReports' => [
                    ['year' => '2022-23', 'fileName' => 'IQAC-MoM-2022-23.pdf', 'fileUrl' => 'https://vcet.edu.in/wp-content/uploads/2024/03/IQAC-MoM-2022-23.pdf'],
                    ['year' => '2021-22', 'fileName' => 'IQAC-MoM-2021-22.pdf', 'fileUrl' => 'https://vcet.edu.in/wp-content/uploads/2023/06/IQAC-MoM-2021-22.pdf'],
                    ['year' => '2020-21', 'fileName' => 'IQAC_MoM_2020_21.pdf', 'fileUrl' => 'https://vcet.edu.in/wp-content/uploads/2022/05/IQAC_MoM_2020_21.pdf'],
                    ['year' => '2019-20', 'fileName' => 'IQAC_MoM_2019_20-1.pdf', 'fileUrl' => 'https://vcet.edu.in/wp-content/uploads/2021/11/IQAC_MoM_2019_20-1.pdf'],
                    ['year' => '2018-19', 'fileName' => 'IQAC_MoM_2018_19-1.pdf', 'fileUrl' => 'https://vcet.edu.in/wp-content/uploads/2021/11/IQAC_MoM_2018_19-1.pdf'],
                    ['year' => '2017-18', 'fileName' => 'IQAC_MoM_2017_18-1.pdf', 'fileUrl' => 'https://vcet.edu.in/wp-content/uploads/2021/11/IQAC_MoM_2017_18-1.pdf'],
                ],
            ],
            'committees/anti-ragging' => [
                'slug' => 'anti-ragging',
                'name' => 'Anti Ragging Committee',
                'objectives' => [
                    'Create sustained awareness about the dehumanizing impact of ragging and promote zero tolerance across the campus environment.',
                    'Maintain continuous vigilance to prevent occurrence and recurrence of ragging through proactive monitoring and intervention.',
                    'Address ragging incidents in a timely and stringent manner through institutional procedures and statutory compliance.',
                ],
                'members' => [
                    ['name' => 'Dr. Rakesh Himte', 'designation' => 'Principal', 'contact' => 'principal@vcet.edu.in'],
                    ['name' => 'Mrs. C.V. Sonarkar', 'designation' => 'Member', 'contact' => 'cv.sonarkar@vcet.edu.in'],
                    ['name' => 'Dr. Sainath Patil', 'designation' => 'Member', 'contact' => 'sainath.patil@vcet.edu.in'],
                    ['name' => 'Mrs. Kanchan Sarmalkar', 'designation' => 'Member', 'contact' => 'kanchan.sarmalkar@vcet.edu.in'],
                    ['name' => 'Mr. Ashok Kanthalu Kamble (Inspector)', 'designation' => 'Member', 'contact' => '--'],
                    ['name' => 'Mr. Abhay Jadhav', 'designation' => 'Member', 'contact' => 'abhay.jadhav@vcet.edu.in'],
                    ['name' => 'Mr. Sanjiv Vedpathak', 'designation' => 'Member', 'contact' => 'sanjiv.vedpathak@vcet.edu.in'],
                ],
            ],
            'committees/grievance' => [
                'slug' => 'grievance',
                'name' => 'Grievance Redressal Committee',
                'objectives' => [
                    'Maintain institutional dignity by fostering peaceful student-student and student-teacher relationships through fair grievance handling.',
                    'Provide accountable and accessible grievance machinery for expeditious redressal and sustained educational harmony in the institute.',
                    'Develop and maintain a policy for investigation, review, and resolution of student and faculty complaints and grievances.',
                    'Create awareness among stakeholders regarding member availability and the formal process to report institutional grievances.',
                ],
                'members' => [
                    ['post' => 'Chairperson', 'name' => 'Dr. Rakesh Himte', 'email' => 'principal@vcet.edu.in'],
                    ['post' => 'Member', 'name' => 'Dr. Uday Aswalekar', 'email' => 'uday.aswalekar@vcet.edu.in'],
                    ['post' => 'Member Nominated by University/DTE', 'name' => '--', 'email' => '--'],
                    ['post' => 'Member', 'name' => 'Dr. Megha Trivedi', 'email' => 'megha.trivedi@vcet.edu.in'],
                ],
            ],
            'committees/sgrc' => [
                'slug' => 'sgrc',
                'name' => 'Student Grievance Redressal Committee (SGRC)',
                'guidelines' => [
                    'Complaint from an aggrieved student shall be addressed to the Chairperson, Student Grievance Redressal Committee (SGRC).',
                    'In considering grievances, the SGRC shall follow the principles of natural justice and procedural fairness.',
                    'The SGRC shall send its recommendations to the institution and complainant within 15 days from complaint receipt.',
                    'Aggrieved students may appeal the SGRC decision to the Ombudsperson within 15 days of receiving the decision.',
                ],
                'members' => [
                    ['post' => 'Chairman', 'name' => 'Dr. Rakesh Himte'],
                    ['post' => 'Member', 'name' => 'Mrs. Ashwini Katkar'],
                    ['post' => 'Member', 'name' => 'Mrs. Smita Jawale'],
                    ['post' => 'Member', 'name' => 'Dr. Swapnil Mane'],
                    ['post' => 'Member', 'name' => 'Ms. Shatakshi Raut (Student)'],
                    ['post' => 'Member', 'name' => 'Mr. Saumya Shah (Student)'],
                ],
            ],
            'committees/sc-st' => [
                'slug' => 'sc-st',
                'name' => 'SC ST Committee',
                'objectives' => [
                    'Ensure effective implementation of central and state policies for backward classes within institutional systems.',
                    'Support SC/ST students in accessing welfare schemes, guidance, and opportunities for educational advancement.',
                    'Provide counseling to address academic and personal challenges faced by SC/ST students in college life.',
                    'Prevent discrimination and atrocities against SC/ST stakeholders by ensuring safe and inclusive institutional practices.',
                    'Monitor reservation policy implementation and ensure eligible SC/ST candidates receive entitled opportunities.',
                    'Maintain a grievance redressal mechanism focused on concerns and issues faced by SC/ST students.',
                ],
                'members' => [
                    ['name' => 'Mrs. C.V. Sonarkar', 'designation' => 'Chairman'],
                    ['name' => 'Dr. Swapnil Mane', 'designation' => 'Member'],
                    ['name' => 'Mr. Sandeep Pawar', 'designation' => 'Member'],
                    ['name' => 'Mrs. Shubhangi Dalvi', 'designation' => 'Member'],
                    ['name' => 'Mr. Sachin Gondke', 'designation' => 'Member'],
                ],
            ],
            'committees/icc' => [
                'slug' => 'icc',
                'name' => 'Internal Complaint Committee',
                'objectives' => [
                    'Create awareness among all employees regarding workplace safety, dignity, and reporting responsibilities under applicable law.',
                    'Declare and enforce zero tolerance for unwelcome acts and behaviors that amount to sexual harassment at workplace.',
                    'Ensure all individuals are treated with respect and no discriminatory conduct is permitted solely on gender basis.',
                    'Provide fair, confidential, and compassionate redressal process through the Internal Complaint Committee mechanism.',
                ],
                'members' => [
                    ['post' => 'Presiding Officer', 'name' => 'Dr. Archana Dongre', 'email' => 'archana.dongre@vcet.edu.in', 'contact' => '91-9291500000', 'address' => 'K.T.Marg,Vasai Road (W)'],
                    ['post' => 'Member', 'name' => 'Dr. Ashish Chaudhari', 'email' => 'ashish.chaudhari@vcet.edu.in', 'contact' => '91-8830385807', 'address' => 'K.T.Marg,Vasai Road (W)'],
                    ['post' => 'Member', 'name' => 'Dr. Anagha Patil', 'email' => 'anagha.patil@vcet.edu.in', 'contact' => '91-9004078402', 'address' => 'K.T.Marg,Vasai Road (W)'],
                    ['post' => 'Member', 'name' => 'Ms. Milan Pawar', 'email' => 'milan.pawar@vcet.edu.in', 'contact' => '91-9702333011', 'address' => 'K.T.Marg,Vasai Road (W)'],
                    ['post' => 'Member', 'name' => 'Ms. Ashlesha Patil', 'email' => 'ashlesha.patil@vcet.edu.in', 'contact' => '91-9833447730', 'address' => 'K.T.Marg,Vasai Road (W)'],
                    ['post' => 'Member', 'name' => 'Mr. Rohan Patil', 'email' => 'rohan.patil@vcet.edu.in', 'contact' => '--', 'address' => 'K.T.Marg,Vasai Road (W)'],
                    ['post' => 'Member', 'name' => 'Ms. Prapti Raut', 'email' => 'prapti.raut@vcet.edu.in', 'contact' => '--', 'address' => 'Student T.E.(EXTC)'],
                    ['post' => 'Member', 'name' => 'Ms. Krisha Chika', 'email' => 'krisha.chika@vcet.edu.in', 'contact' => '--', 'address' => 'Student T.E.(COMP)'],
                ],
            ],
            'committees/equal-opportunity' => [
                'slug' => 'equal-opportunity',
                'name' => 'Equal Opportunity Cell',
                'objectives' => [
                    'Ensuring campus accessibility and barrier-free environment for differently-abled students.',
                    'Creating an inclusive environment that respects diversity and promotes equal participation.',
                    'Providing additional academic support through assistive technology, scribes, and extra time.',
                    'Assisting eligible students in availing government scholarships and financial aid.',
                    'Special career counseling and placement support for disadvantaged students.',
                    'Conducting skill enhancement workshops and training programs for holistic development.',
                ],
                'activities' => [
                    'Orientation programs for newly admitted students from disadvantaged backgrounds',
                    'Providing assistive devices and technology for differently-abled students',
                    'Organizing sensitization workshops for faculty and staff',
                    'Facilitating wheelchair accessibility and ramp facilities across campus',
                    'Arranging sign language interpreters and special educators as needed',
                    'Coordinating with government agencies for welfare schemes and benefits',
                    'Conducting mentoring sessions for academic and personal development',
                    'Organizing awareness drives on disability rights and inclusion',
                    'Facilitating internship and placement opportunities through corporate partnerships',
                ],
                'documents' => [
                    ['title' => 'Equal Opportunity Cell Policy', 'fileName' => null, 'fileUrl' => null, 'pdfUrl' => ''],
                ],
            ],
            'committees/sedg' => [
                'slug' => 'sedg',
                'name' => 'SEDG Cell',
                'aboutPoints' => [
                    'Providing comprehensive support to students from socio-economically disadvantaged groups for their holistic development.',
                    'Offering remedial coaching, mentoring, and academic assistance to help students excel in their studies.',
                    'Facilitating access to scholarships, fee waivers, free ships, and other financial aid from government and private sources.',
                    'Providing career counseling, placement assistance, and skill development opportunities.',
                    'Conducting workshops, seminars, and awareness programs for personal and professional growth.',
                    'Working towards reducing the disparity between socio-economically advantaged and disadvantaged students.',
                ],
                'initiatives' => [
                    'Identifying and enrolling students from SEDG backgrounds during admissions',
                    'Providing free study materials, textbooks, and access to digital learning resources',
                    'Organizing bridge courses and remedial classes in core subjects',
                    'Facilitating government scholarship applications and documentation support',
                    'Conducting personality development and soft skills training workshops',
                    'Arranging counseling sessions for emotional and psychological well-being',
                    'Coordinating with NGOs and social organizations for additional support',
                    'Mentoring sessions by alumni from similar backgrounds',
                    'Organizing awareness programs on rights, entitlements, and government schemes',
                    'Facilitating participation in co-curricular and extra-curricular activities',
                ],
                'documents' => [
                    ['title' => 'SEDG Cell Policy', 'fileName' => null, 'fileUrl' => null, 'pdfUrl' => ''],
                ],
            ],
        ];

        foreach ($pages as $slug => $data) {
            PageData::query()->updateOrCreate(['slug' => $slug], ['data' => $data]);
        }
    }
}
