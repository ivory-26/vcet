<?php

namespace Database\Seeders;

use App\Models\PageData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class ExamPageContentSeeder extends Seeder
{
    public function run(): void
    {
        $sections = $this->sections();

        foreach ($sections as $slug => $data) {
            PageData::query()->updateOrCreate(
                ['slug' => "exam/{$slug}"],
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
                'name' => 'Examination Overview',
                'description' => 'Comprehensive information about the examination system, policies, and procedures at VCET.',
                'intro' => "The Examination Section at Vidyavardhini's College of Engineering and Technology (VCET) is responsible for the smooth conduct of all academic examinations. We ensure adherence to University of Mumbai examination guidelines and maintain the highest standards of academic integrity.",
                'contactInfo' => [
                    'incharge' => 'Prof. Vishal Pande',
                    'designation' => 'Exam Incharge',
                    'email' => 'icexam_vcet@vcet.edu.in',
                    'phone' => '+91-250-2338234',
                    'office' => 'Administrative Block, Ground Floor',
                    'hours' => 'Monday to Saturday: 9:00 AM - 5:00 PM',
                    'isActive' => true,
                ],
                'keyResponsibilities' => [
                    ['title' => 'Examination Coordination', 'description' => 'Coordinating with University of Mumbai for semester examinations, hall ticket generation, and result processing.', 'displayOrder' => 1, 'isActive' => true],
                    ['title' => 'Internal Assessment', 'description' => 'Managing internal assessment tests (IA), attendance verification, and continuous evaluation throughout the semester.', 'displayOrder' => 2, 'isActive' => true],
                    ['title' => 'Examination Conduct', 'description' => 'Ensuring fair and transparent conduct of examinations including invigilation arrangements, question paper handling, and answer booklet management.', 'displayOrder' => 3, 'isActive' => true],
                    ['title' => 'Grievance Redressal', 'description' => 'Addressing student queries and concerns related to examinations, results, and evaluation through proper channels.', 'displayOrder' => 4, 'isActive' => true],
                ],
                'updatedAt' => $now,
            ],
            'schedule' => [
                'slug' => 'schedule',
                'name' => 'Examination Schedule',
                'description' => 'Current semester examination timetables and important dates.',
                'intro' => 'Find the latest examination schedules for all semesters and branches. All timetables are published as per University of Mumbai guidelines.',
                'currentSemester' => 'Even Semester 2025-26',
                'academicYear' => '2025-26',
                'timetables' => [
                    [
                        'title' => 'Final Year Engineering (Semester VIII) - End Semester Examination',
                        'branch' => 'All Branches',
                        'examType' => 'Theory',
                        'year' => 'Final Year',
                        'semester' => 'VIII',
                        'startDate' => '2026-05-15',
                        'endDate' => '2026-06-05',
                        'pdfPath' => 'pdfs/exam/FE_SemVIII_Timetable_May2026.pdf',
                        'publishedOn' => '2026-04-01',
                        'displayOrder' => 1,
                        'isActive' => true,
                    ],
                    [
                        'title' => 'Third Year Engineering (Semester VI) - End Semester Examination',
                        'branch' => 'All Branches',
                        'examType' => 'Theory & Practical',
                        'year' => 'Third Year',
                        'semester' => 'VI',
                        'startDate' => '2026-05-16',
                        'endDate' => '2026-06-06',
                        'pdfPath' => 'pdfs/exam/TE_SemVI_Timetable_May2026.pdf',
                        'publishedOn' => '2026-04-01',
                        'displayOrder' => 2,
                        'isActive' => true,
                    ],
                    [
                        'title' => 'Second Year Engineering (Semester IV) - End Semester Examination',
                        'branch' => 'All Branches',
                        'examType' => 'Theory & Practical',
                        'year' => 'Second Year',
                        'semester' => 'IV',
                        'startDate' => '2026-05-17',
                        'endDate' => '2026-06-07',
                        'pdfPath' => 'pdfs/exam/SE_SemIV_Timetable_May2026.pdf',
                        'publishedOn' => '2026-04-01',
                        'displayOrder' => 3,
                        'isActive' => true,
                    ],
                    [
                        'title' => 'First Year Engineering (Semester II) - End Semester Examination',
                        'branch' => 'All Branches',
                        'examType' => 'Theory & Practical',
                        'year' => 'First Year',
                        'semester' => 'II',
                        'startDate' => '2026-05-18',
                        'endDate' => '2026-06-08',
                        'pdfPath' => 'pdfs/exam/FY_SemII_Timetable_May2026.pdf',
                        'publishedOn' => '2026-04-01',
                        'displayOrder' => 4,
                        'isActive' => true,
                    ],
                ],
                'importantDates' => [
                    ['event' => 'Examination Form Submission (Regular Students)', 'date' => '2026-04-10', 'displayOrder' => 1, 'isActive' => true],
                    ['event' => 'Examination Form Submission (Ex-Students)', 'date' => '2026-04-15', 'displayOrder' => 2, 'isActive' => true],
                    ['event' => 'Hall Ticket Distribution', 'date' => '2026-05-05', 'displayOrder' => 3, 'isActive' => true],
                    ['event' => 'Examination Commencement', 'date' => '2026-05-15', 'displayOrder' => 4, 'isActive' => true],
                    ['event' => 'Practical Examinations', 'date' => '2026-05-08 to 2026-05-14', 'displayOrder' => 5, 'isActive' => true],
                ],
                'updatedAt' => $now,
            ],
            'rules' => [
                'slug' => 'rules',
                'name' => 'Examination Rules & Regulations',
                'description' => 'Essential examination rules, conduct guidelines, and disciplinary policies.',
                'intro' => 'All students must strictly adhere to the examination rules and regulations as prescribed by the University of Mumbai and VCET. Violation of any rule may lead to disciplinary action.',
                'ruleCategories' => [
                    [
                        'category' => 'Eligibility Criteria',
                        'description' => 'Minimum requirements for appearing in semester examinations.',
                        'displayOrder' => 1,
                        'isActive' => true,
                        'rules' => [
                            ['title' => 'Attendance Requirement', 'description' => 'Students must have a minimum of 75% attendance in theory and practical courses. Students with less than 75% but more than 65% attendance may be allowed to appear with prior permission from the Principal and payment of a condonation fee as per university norms.', 'displayOrder' => 1, 'isActive' => true],
                            ['title' => 'Internal Assessment', 'description' => 'Students must have completed all internal assessments, term work, practical journals, and assignments as prescribed by the university and department.', 'displayOrder' => 2, 'isActive' => true],
                            ['title' => 'Examination Fees', 'description' => 'All examination fees must be paid within the stipulated deadline. Late payment will attract additional penalties as per university regulations.', 'displayOrder' => 3, 'isActive' => true],
                            ['title' => 'No Dues Certificate', 'description' => 'Students must clear all pending dues including library books, laboratory equipment, hostel fees, and other institutional charges before collecting their hall tickets.', 'displayOrder' => 4, 'isActive' => true],
                        ],
                    ],
                    [
                        'category' => 'Examination Conduct',
                        'description' => 'Guidelines to be followed during examination.',
                        'displayOrder' => 2,
                        'isActive' => true,
                        'rules' => [
                            ['title' => 'Hall Ticket', 'description' => 'Students must carry their hall ticket and college ID card to every examination. Entry without a valid hall ticket is strictly prohibited.', 'displayOrder' => 1, 'isActive' => true],
                            ['title' => 'Reporting Time', 'description' => 'Students must report to the examination hall 15 minutes before the scheduled time. Entry after 30 minutes of commencement will not be permitted.', 'displayOrder' => 2, 'isActive' => true],
                            ['title' => 'Permitted Materials', 'description' => 'Only authorized materials such as non-programmable calculators, log tables, and university-approved instruments are allowed. Mobile phones, smartwatches, and electronic devices must be switched off and deposited with the invigilator.', 'displayOrder' => 3, 'isActive' => true],
                            ['title' => 'Answer Sheet Protocol', 'description' => 'Use only blue or black pen for writing answers. Pencil is allowed only for diagrams and graphs. All answer sheets must be properly signed and numbered before submission.', 'displayOrder' => 4, 'isActive' => true],
                            ['title' => 'Discipline', 'description' => 'Maintain complete silence in the examination hall. Any form of communication, copying, or use of unfair means will result in severe disciplinary action including expulsion from the examination.', 'displayOrder' => 5, 'isActive' => true],
                        ],
                    ],
                    [
                        'category' => 'Unfair Means & Malpractice',
                        'description' => 'Consequences of academic dishonesty.',
                        'displayOrder' => 3,
                        'isActive' => true,
                        'rules' => [
                            ['title' => 'Prohibited Activities', 'description' => 'Possession of unauthorized materials, copying from other students, using mobile phones, impersonation, and any form of cheating constitute unfair means.', 'displayOrder' => 1, 'isActive' => true],
                            ['title' => 'Penalties', 'description' => 'Penalties for unfair means range from cancellation of the particular examination to debarment from all university examinations for a specified period, as determined by the University Unfair Means Committee.', 'displayOrder' => 2, 'isActive' => true],
                            ['title' => 'Reporting Procedure', 'description' => 'All cases of suspected unfair means are reported to the University of Mumbai with detailed documentation. The university conducts inquiries and announces the final verdict.', 'displayOrder' => 3, 'isActive' => true],
                        ],
                    ],
                    [
                        'category' => 'Result & Revaluation',
                        'description' => 'Post-examination procedures and options.',
                        'displayOrder' => 4,
                        'isActive' => true,
                        'rules' => [
                            ['title' => 'Result Declaration', 'description' => 'Results are declared by the University of Mumbai and published on the official university portal. Students can access their results using their hall ticket number and seat number.', 'displayOrder' => 1, 'isActive' => true],
                            ['title' => 'Revaluation', 'description' => 'Students who are not satisfied with their marks can apply for revaluation within 15 days of result declaration by paying the prescribed fees. Revaluation is conducted by the university following a blind reassessment process.', 'displayOrder' => 2, 'isActive' => true],
                            ['title' => 'Photocopy of Answer Sheets', 'description' => 'Students can obtain photocopies of their answer sheets by applying through the university portal and paying the requisite fees. This helps students analyze their performance and identify areas for improvement.', 'displayOrder' => 3, 'isActive' => true],
                            ['title' => 'Grace Marks', 'description' => 'Grace marks are awarded by the university as per its grace marks policy to help students pass or improve their class. The decision is entirely at the discretion of the university.', 'displayOrder' => 4, 'isActive' => true],
                        ],
                    ],
                ],
                'updatedAt' => $now,
            ],
            'forms' => [
                'slug' => 'forms',
                'name' => 'Examination Forms & Applications',
                'description' => 'Download examination-related forms and application templates.',
                'intro' => 'Access all necessary examination forms including regular examination forms, revaluation applications, and other essential documents.',
                'formCategories' => [
                    [
                        'category' => 'Semester Examination Forms',
                        'description' => 'Forms for appearing in regular semester examinations.',
                        'displayOrder' => 1,
                        'isActive' => true,
                        'forms' => [
                            ['title' => 'Regular Examination Form (In-Semester Students)', 'description' => 'For current students appearing in regular semester examinations.', 'pdfPath' => 'pdfs/exam/Regular_Exam_Form.pdf', 'displayOrder' => 1, 'isActive' => true],
                            ['title' => 'Ex-Student Examination Form', 'description' => 'For alumni students appearing for pending examinations or improvements.', 'pdfPath' => 'pdfs/exam/Ex_Student_Exam_Form.pdf', 'displayOrder' => 2, 'isActive' => true],
                            ['title' => 'Practical Examination Form', 'description' => 'Separate form for practical examinations and term work submission.', 'pdfPath' => 'pdfs/exam/Practical_Exam_Form.pdf', 'displayOrder' => 3, 'isActive' => true],
                        ],
                    ],
                    [
                        'category' => 'Post-Result Applications',
                        'description' => 'Forms to be submitted after result declaration.',
                        'displayOrder' => 2,
                        'isActive' => true,
                        'forms' => [
                            ['title' => 'Revaluation Application Form', 'description' => 'Apply for reassessment of your answer sheets. Fees: Rs. 300 per course.', 'pdfPath' => 'pdfs/exam/Revaluation_Form.pdf', 'displayOrder' => 1, 'isActive' => true],
                            ['title' => 'Photocopy of Answer Sheets Request', 'description' => 'Request certified photocopies of your answer sheets for analysis.', 'pdfPath' => 'pdfs/exam/Answer_Sheet_Copy_Form.pdf', 'displayOrder' => 2, 'isActive' => true],
                            ['title' => 'Statement of Marks Application', 'description' => 'Request duplicate or additional statement of marks.', 'pdfPath' => 'pdfs/exam/Statement_Marks_Form.pdf', 'displayOrder' => 3, 'isActive' => true],
                            ['title' => 'Duplicate Hall Ticket Request', 'description' => 'Apply for duplicate hall ticket in case of loss or damage.', 'pdfPath' => 'pdfs/exam/Duplicate_Hall_Ticket_Form.pdf', 'displayOrder' => 4, 'isActive' => true],
                        ],
                    ],
                    [
                        'category' => 'Special Circumstances',
                        'description' => 'Forms for exemptions and special cases.',
                        'displayOrder' => 3,
                        'isActive' => true,
                        'forms' => [
                            ['title' => 'Attendance Condonation Request', 'description' => 'Request for attendance shortage exemption with valid medical or emergency reasons.', 'pdfPath' => 'pdfs/exam/Attendance_Condonation_Form.pdf', 'displayOrder' => 1, 'isActive' => true],
                            ['title' => 'Medical Exemption Application', 'description' => 'Apply for medical exemption from examinations with supporting documents.', 'pdfPath' => 'pdfs/exam/Medical_Exemption_Form.pdf', 'displayOrder' => 2, 'isActive' => true],
                            ['title' => 'Improvement Examination Form', 'description' => 'For students wishing to improve their grades in passed subjects.', 'pdfPath' => 'pdfs/exam/Improvement_Exam_Form.pdf', 'displayOrder' => 3, 'isActive' => true],
                        ],
                    ],
                ],
                'generalInstructions' => [
                    'All forms must be filled completely and legibly.',
                    'Attach all required documents as mentioned in the form.',
                    'Submit the form along with prescribed fees before the deadline.',
                    'Keep a photocopy of the submitted form for your records.',
                    'Forms submitted after the deadline will attract late fees as per university norms.',
                ],
                'updatedAt' => $now,
            ],
            'faq' => [
                'slug' => 'faq',
                'name' => 'Frequently Asked Questions',
                'description' => 'Common queries about examinations answered.',
                'intro' => 'Find answers to commonly asked questions about examinations, results, and related procedures. For additional queries, contact the Examination Section.',
                'faqCategories' => [
                    [
                        'category' => 'General Examination Queries',
                        'displayOrder' => 1,
                        'isActive' => true,
                        'questions' => [
                            [
                                'question' => 'What is the minimum attendance required to appear for semester examinations?',
                                'answer' => 'Students must have a minimum of 75% attendance in theory and practical courses. However, students with 65-75% attendance can apply for attendance condonation by paying the prescribed fees and obtaining permission from the Principal.',
                                'displayOrder' => 1,
                                'isActive' => true,
                            ],
                            [
                                'question' => 'How do I download my hall ticket?',
                                'answer' => 'Hall tickets are generated by the University of Mumbai and can be downloaded from the official university exam portal using your PRN (Permanent Registration Number) and other credentials. The college will also inform students when hall tickets are available for download.',
                                'displayOrder' => 2,
                                'isActive' => true,
                            ],
                            [
                                'question' => 'What should I do if I miss an examination due to medical reasons?',
                                'answer' => 'In case of medical emergencies, you must submit a medical certificate from a registered medical practitioner within 7 days of the examination. The college will forward your application to the university for consideration of a special examination or other provisions as per university rules.',
                                'displayOrder' => 3,
                                'isActive' => true,
                            ],
                            [
                                'question' => 'Can I appear for examinations if I have pending fees?',
                                'answer' => 'No, students with pending college fees or other dues will not be issued hall tickets. You must clear all dues before the hall ticket distribution date to appear for examinations.',
                                'displayOrder' => 4,
                                'isActive' => true,
                            ],
                        ],
                    ],
                    [
                        'category' => 'Results & Evaluation',
                        'displayOrder' => 2,
                        'isActive' => true,
                        'questions' => [
                            [
                                'question' => 'When and where are examination results declared?',
                                'answer' => 'Results are declared by the University of Mumbai on their official portal (www.mumresults.in or mu.ac.in). The tentative result declaration is usually 45-60 days after the last examination date. Students will be notified via official college communication channels.',
                                'displayOrder' => 1,
                                'isActive' => true,
                            ],
                            [
                                'question' => 'How can I apply for revaluation of my answer sheets?',
                                'answer' => 'Revaluation applications can be submitted online through the University of Mumbai portal within 15 days of result declaration. You need to pay Rs. 300 per subject for revaluation. The university will reassess your answer sheets, and if there is a change in marks, your result will be updated accordingly.',
                                'displayOrder' => 2,
                                'isActive' => true,
                            ],
                            [
                                'question' => 'What is the passing criterion for semester examinations?',
                                'answer' => 'To pass a subject, you must obtain a minimum of 40% marks in both internal assessment (IA) and external semester examination (ESE) separately. Additionally, you must secure at least 40% marks in the aggregate of IA and ESE combined.',
                                'displayOrder' => 3,
                                'isActive' => true,
                            ],
                            [
                                'question' => 'Can I get a photocopy of my answer sheets?',
                                'answer' => 'Yes, you can apply for certified photocopies of your answer sheets through the university portal by paying the prescribed fees (Rs. 400 per subject). This service helps students understand their performance and identify areas for improvement.',
                                'displayOrder' => 4,
                                'isActive' => true,
                            ],
                        ],
                    ],
                    [
                        'category' => 'Improvements & Re-Attempts',
                        'displayOrder' => 3,
                        'isActive' => true,
                        'questions' => [
                            [
                                'question' => 'Can I appear for improvement examinations in passed subjects?',
                                'answer' => 'Yes, students who have passed can appear for improvement examinations to enhance their grades. However, improvement is allowed only once per subject, and you must appear within the validity period as specified by the university. If you score lower in the improvement exam, your original marks will be retained.',
                                'displayOrder' => 1,
                                'isActive' => true,
                            ],
                            [
                                'question' => 'How many times can I attempt a failed subject?',
                                'answer' => 'There is no limit on the number of attempts for failed subjects. You can keep appearing until you pass. However, you must complete your degree within the maximum duration specified by the university (typically 8 years for a 4-year degree program).',
                                'displayOrder' => 2,
                                'isActive' => true,
                            ],
                            [
                                'question' => 'Can I appear for the next semester if I have backlogs?',
                                'answer' => 'Yes, students with backlogs (ATKT - Allowed To Keep Terms) can progress to the next semester and appear for those examinations. You can simultaneously appear for backlog examinations and current semester examinations as per the revised CBCS (Credit Based Choice System) regulations.',
                                'displayOrder' => 3,
                                'isActive' => true,
                            ],
                        ],
                    ],
                    [
                        'category' => 'Grace Marks & Special Provisions',
                        'displayOrder' => 4,
                        'isActive' => true,
                        'questions' => [
                            [
                                'question' => 'How are grace marks awarded?',
                                'answer' => 'Grace marks are awarded automatically by the University of Mumbai as per their grace marks policy. Students can receive grace marks to pass a subject or to improve their class/division. The maximum grace marks that can be awarded is subject to university regulations and varies based on the number of subjects and performance.',
                                'displayOrder' => 1,
                                'isActive' => true,
                            ],
                            [
                                'question' => 'What provisions exist for students with disabilities?',
                                'answer' => 'Students with disabilities can avail of special provisions such as extra time (usually 20 minutes per hour), use of scribes, larger fonts, and separate examination halls. You must submit relevant medical certificates and apply for these provisions well in advance through the Examination Section.',
                                'displayOrder' => 2,
                                'isActive' => true,
                            ],
                            [
                                'question' => 'What happens in case of paper leakage or unfair means cases?',
                                'answer' => 'In case of paper leakage, the university may cancel the examination and conduct a re-examination. For unfair means cases, strict disciplinary action is taken as per university rules, which may include cancellation of the examination, debarment from future examinations, or even expulsion from the university.',
                                'displayOrder' => 3,
                                'isActive' => true,
                            ],
                        ],
                    ],
                ],
                'contactForMoreQueries' => 'For queries not listed above, please contact the Examination Section at icexam_vcet@vcet.edu.in or visit the Examination Office during working hours.',
                'updatedAt' => $now,
            ],
            'resources' => [
                'slug' => 'resources',
                'name' => 'Examination Resources & Links',
                'description' => 'Important links, documents, and reference materials for examinations.',
                'intro' => 'Access important external links, university resources, and reference materials related to examinations.',
                'externalLinks' => [
                    [
                        'category' => 'University Portals',
                        'displayOrder' => 1,
                        'isActive' => true,
                        'links' => [
                            ['title' => 'University of Mumbai Official Website', 'url' => 'https://mu.ac.in', 'description' => 'Main university website with all official notifications and updates.', 'displayOrder' => 1, 'isActive' => true],
                            ['title' => 'Mumbai University Examination Portal', 'url' => 'https://exam.mu.ac.in', 'description' => 'Portal for examination forms, hall tickets, and examination-related services.', 'displayOrder' => 2, 'isActive' => true],
                            ['title' => 'Mumbai University Results Portal', 'url' => 'https://mumresults.in', 'description' => 'Official portal to check semester examination results.', 'displayOrder' => 3, 'isActive' => true],
                            ['title' => 'Student Login Portal (MU)', 'url' => 'https://portal.mu.ac.in', 'description' => 'Unified student portal for forms, fees, and academic services.', 'displayOrder' => 4, 'isActive' => true],
                        ],
                    ],
                    [
                        'category' => 'Syllabi & Curricula',
                        'displayOrder' => 2,
                        'isActive' => true,
                        'links' => [
                            ['title' => 'Engineering Syllabus (All Branches)', 'url' => 'https://mu.ac.in/engineering-syllabus', 'description' => 'Complete syllabus for all engineering programs and revisions.', 'displayOrder' => 1, 'isActive' => true],
                            ['title' => 'Revised CBCS Curriculum', 'url' => 'https://mu.ac.in/cbcs-curriculum', 'description' => 'Credit Based Choice System curriculum and course structure.', 'displayOrder' => 2, 'isActive' => true],
                            ['title' => 'Previous Year Question Papers', 'url' => 'https://mu.ac.in/question-papers', 'description' => 'Repository of previous semester and annual examination papers.', 'displayOrder' => 3, 'isActive' => true],
                        ],
                    ],
                    [
                        'category' => 'Regulations & Ordinances',
                        'displayOrder' => 3,
                        'isActive' => true,
                        'links' => [
                            ['title' => 'Examination Ordinances', 'url' => 'https://mu.ac.in/examination-ordinances', 'description' => 'Complete examination rules, regulations, and ordinances.', 'displayOrder' => 1, 'isActive' => true],
                            ['title' => 'Grace Marks Policy', 'url' => 'https://mu.ac.in/grace-marks-policy', 'description' => 'Detailed policy on grace marks eligibility and calculation.', 'displayOrder' => 2, 'isActive' => true],
                            ['title' => 'Unfair Means Guidelines', 'url' => 'https://mu.ac.in/unfair-means-policy', 'description' => 'Guidelines on academic malpractice and disciplinary actions.', 'displayOrder' => 3, 'isActive' => true],
                        ],
                    ],
                ],
                'downloadableResources' => [
                    ['title' => 'Examination Guidelines Handbook', 'description' => 'Comprehensive handbook covering all examination procedures and policies.', 'pdfPath' => 'pdfs/exam/Exam_Guidelines_Handbook.pdf', 'displayOrder' => 1, 'isActive' => true],
                    ['title' => 'Answer Writing Tips', 'description' => 'Best practices for effective answer writing and time management during exams.', 'pdfPath' => 'pdfs/exam/Answer_Writing_Tips.pdf', 'displayOrder' => 2, 'isActive' => true],
                    ['title' => 'Examination Calendar 2025-26', 'description' => 'Complete academic and examination calendar for the current year.', 'pdfPath' => 'pdfs/exam/Exam_Calendar_2025-26.pdf', 'displayOrder' => 3, 'isActive' => true],
                    ['title' => 'Student Help Guide', 'description' => 'Step-by-step guide for students covering forms, fees, and exam procedures.', 'pdfPath' => 'pdfs/exam/Student_Help_Guide.pdf', 'displayOrder' => 4, 'isActive' => true],
                ],
                'updatedAt' => $now,
            ],
        ];
    }
}
