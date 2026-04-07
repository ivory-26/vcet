<?php

namespace Database\Seeders;

use App\Models\PageData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class AcademicsPageContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now()->toIso8601String();

        $data = [
            'dean' => [
                'name' => 'Dr. Vikas Gupta',
                'qualification' => 'Ph D (Electronics and Communication Engineering)',
                'designation' => 'Dean, Academics',
                'institution' => "Vidyavardhini's College of Engineering & Technology (VCET), Vasai.",
                'message' => "It is my pleasure to welcome you to Vidyavardhini's College of Engineering & Technology (VCET), Vasai, an institution committed to academic excellence and overall growth. At VCET, education transforms not only professional ability but also character, confidence, and responsibility.

As an autonomous institution, we have academic flexibility to build and adapt our curriculum in response to changing market expectations and emerging technology. This adaptability allows us to offer multidisciplinary electives, value-added programs, and project-based learning experiences that supplement classroom education and improve practical comprehension.

Our academic methodology is underpinned by Outcome-Based Education principles, which ensure that learning outcomes are measurable, relevant, and in line with national quality requirements.

We retain a strong emphasis on academic rigor, which is reinforced by ongoing internal evaluation, transparent assessment processes, and systematic quality audits. Our faculty members use research-based teaching methods that promote critical thinking and analytical abilities. Learning at VCET goes beyond textbooks, with well-equipped laboratories, internships, field trips, and collaborative projects that provide valuable real-world experiences.

Our academic culture values innovation and research. Our Innovation and Entrepreneurship initiatives, and technical groups enable students to experiment with new ideas and discover creative solutions to current problems. Participation in conferences, research publications, and patent-related projects reinforces our commitment to knowledge development and responsible innovation.

In addition, we provide training in soft skills, aptitude development, and new domains such as AI, Data Science, the Internet of Things, and robotics. This comprehensive strategy ensures that our graduates are prepared for both immediate employment and long-term professional advancement.

Our Training and Placement Cell works tirelessly to establish excellent partnerships with reputable businesses across industries. Through specialized training modules, technical workshops, and mock recruiting exercises, we provide students with the confidence and competence they need to succeed in competitive selection processes. Our consistent placement record indicates the industry's trust in our students and the quality of education they get.

At VCET, we try to foster discipline, ethical responsibility, and a spirit of lifelong learning. We are devoted to developing individuals who are technically sound, socially conscious, and ready to make important contributions to society.

I invite aspiring students and stakeholders to join us on this journey of development and achievement. Let us work together to create a future based on knowledge, honesty, creativity, and meaningful action.",
                'imageUrl' => '/images/Professor Teacher Profile/Dr.Vikas-Gupta/imgi_8_Dr.Vikas-Gupta-225x300.jpg',
            ],
            'academicCalendars' => [
                ['title' => 'EVEN SEM 2025-26 SE TE BE (Tentative)', 'year' => '2025-26', 'description' => 'TENTATIVE', 'fileUrl' => '/pdfs/Academics/AcademicCalender/Academic_Calendar_Even_2025-26.pdf', 'fileName' => 'Academic_Calendar_Even_2025-26.pdf'],
                ['title' => 'ODD SEM 2025-26 SE TE BE', 'year' => '2025-26', 'description' => 'Published', 'fileUrl' => '/pdfs/Academics/AcademicCalender/acad-calen-odd-25-26(SE,TE,BE).pdf', 'fileName' => 'acad-calen-odd-25-26(SE,TE,BE).pdf'],
                ['title' => 'EVEN SEM 2024-25', 'year' => '2024-25', 'description' => 'Published', 'fileUrl' => '/pdfs/Academics/AcademicCalender/Academic_Calender_2024_25_Even_2025-1.pdf', 'fileName' => 'Academic_Calender_2024_25_Even_2025-1.pdf'],
                ['title' => 'ODD SEM 2024-25 FE ME', 'year' => '2024-25', 'description' => 'Published', 'fileUrl' => '/pdfs/Academics/AcademicCalender/Academic_Calendar_Odd-24-25(FE,ME,Sem1).pdf', 'fileName' => 'Academic_Calendar_Odd-24-25(FE,ME,Sem1).pdf'],
                ['title' => 'ODD SEM 2024-25 SE TE BE', 'year' => '2024-25', 'description' => 'Published', 'fileUrl' => '/pdfs/Academics/AcademicCalender/Academic_Calendar_Odd-24-25(SE,TE,BE).pdf', 'fileName' => 'Academic_Calendar_Odd-24-25(SE,TE,BE).pdf'],
                ['title' => 'EVEN SEM 2023-24 SE TE BE', 'year' => '2023-24', 'description' => 'Published', 'fileUrl' => '/pdfs/Academics/AcademicCalender/Academic-Calendar_Even-Sem_-2023-2024.pdf', 'fileName' => 'Academic-Calendar_Even-Sem_-2023-2024.pdf'],
                ['title' => 'EVEN SEM 2022-23 SE TE BE', 'year' => '2022-23', 'description' => 'Published', 'fileUrl' => '/pdfs/Academics/AcademicCalender/Academic-Calendar-Even-Semester-2022-23-SE-TE-BE.pdf', 'fileName' => 'Academic-Calendar-Even-Semester-2022-23-SE-TE-BE.pdf'],
                ['title' => 'FE & ME EVEN SEM 2022-23', 'year' => '2022-23', 'description' => 'Published', 'fileUrl' => '/pdfs/Academics/AcademicCalender/FE_SemII_Academic_Calendar2022-23(EvenSem).pdf', 'fileName' => 'FE_SemII_Academic_Calendar2022-23(EvenSem).pdf'],
                ['title' => 'FE ODD SEM 2022-23', 'year' => '2022-23', 'description' => 'Published', 'fileUrl' => '/pdfs/Academics/AcademicCalender/Academic-Calendar-Odd-Semester-2022-23-F.E.pdf', 'fileName' => 'Academic-Calendar-Odd-Semester-2022-23-F.E.pdf'],
            ],
            'programBooklets' => [
                [
                    'title' => 'Honours / Minor Degree Program - Booklet Part 1',
                    'description' => 'Program structure, framework, and implementation guidelines.',
                    'year' => '2025-26',
                    'fileUrl' => '/pdfs/Academics/Honours-Minor-Degree-Program/Honours-Minor-Degree-Program-_Booklet_Part-1-Final.pdf',
                    'fileName' => 'Honours-Minor-Degree-Program-_Booklet_Part-1-Final.pdf',
                ],
                [
                    'title' => 'Honours / Minor Degree Program - Booklet Part 2',
                    'description' => 'Detailed syllabus for Honours and Minor degree pathways.',
                    'year' => '2025-26',
                    'fileUrl' => '/pdfs/Academics/Honours-Minor-Degree-Program/Honours-Minor-Degree-Program-Booklet-_Part-2_Detailed-Syllabus-Final.pdf',
                    'fileName' => 'Honours-Minor-Degree-Program-Booklet-_Part-2_Detailed-Syllabus-Final.pdf',
                ],
            ],
            'obe' => [
                'title' => 'Outcome Based Education Framework',
                'description' => 'Our OBE model centers on defined Graduate Attributes (POs). Inputs from stakeholders drive the Vision, Mission, and Objectives, which trickle down to Course Outcomes and Continuous Improvement.',
                'imageUrl' => null,
            ],
            'updatedAt' => $now,
        ];

        PageData::query()->updateOrCreate(
            ['slug' => 'academics'],
            ['data' => $data]
        );
    }
}
