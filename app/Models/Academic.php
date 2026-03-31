<?php

namespace App\Models;

use App\Support\ProjectUploads;
use Illuminate\Database\Eloquent\Model;

class Academic extends Model
{
    /**
     * Image storage paths (relative to public folder).
     * Using existing folder structure.
     */
    public const DEAN_IMAGE_PATH = 'images/Academics/Dean_academics_desk';
    public const OBE_IMAGE_PATH = 'images/Academics/obe';

    private const DEFAULT_PROGRAM_BOOKLETS = [
        [
            'title' => 'Booklet Part 1',
            'description' => '',
            'year' => '2022-23',
            'fileUrl' => 'https://vcet.edu.in/wp-content/uploads/2022/08/Honours-Minor-Degree-Program-_Booklet_Part-1-Final.pdf',
            'fileName' => null,
        ],
        [
            'title' => 'Booklet Part 2',
            'description' => '',
            'year' => '2022-23',
            'fileUrl' => 'https://vcet.edu.in/wp-content/uploads/2022/08/Honours-Minor-Degree-Program-Booklet-_Part-2_Detailed-Syllabus-Final.pdf',
            'fileName' => null,
        ],
    ];

    private const DEFAULT_ACADEMIC_CALENDARS = [
        [
            'title' => 'EVEN SEM 2025-26 SE TE BE (Tentative)',
            'description' => 'TENTATIVE',
            'year' => '2025-26',
            'fileUrl' => 'https://vcet.edu.in/wp-content/uploads/2026/01/Academic_Calendar_Even_2025-26.pdf',
            'fileName' => null,
        ],
        [
            'title' => 'ODD SEM 2025-26 SE TE BE',
            'description' => '',
            'year' => '2025-26',
            'fileUrl' => 'https://vcet.edu.in/wp-content/uploads/2025/08/acad-calen-odd-25-26.pdf',
            'fileName' => null,
        ],
        [
            'title' => 'EVEN SEM 2024-25',
            'description' => '',
            'year' => '2024-25',
            'fileUrl' => 'https://vcet.edu.in/wp-content/uploads/2024/12/Academic_Calender_2024_25_Even_2025-1.pdf',
            'fileName' => null,
        ],
        [
            'title' => 'ODD SEM 2024-25 FE ME',
            'description' => '',
            'year' => '2024-25',
            'fileUrl' => 'https://vcet.edu.in/wp-content/uploads/2024/09/Adobe-Scan-13-Sep-2024.pdf',
            'fileName' => null,
        ],
        [
            'title' => 'ODD SEM 2024-25 SE TE BE',
            'description' => '',
            'year' => '2024-25',
            'fileUrl' => 'https://vcet.edu.in/wp-content/uploads/2024/07/Adobe-Scan-05-Jul-2024-3.pdf',
            'fileName' => null,
        ],
        [
            'title' => 'EVEN SEM 2023-24 SE TE BE',
            'description' => '',
            'year' => '2023-24',
            'fileUrl' => 'https://vcet.edu.in/wp-content/uploads/2024/06/Academic-Calendar_Even-Sem_-2023-2024.pdf',
            'fileName' => null,
        ],
        [
            'title' => 'EVEN SEM 2022-23 SE TE BE',
            'description' => '',
            'year' => '2022-23',
            'fileUrl' => 'https://vcet.edu.in/wp-content/uploads/2023/01/Academic-Calendar-Even-Semester-2022-23-SE-TE-BE.pdf',
            'fileName' => null,
        ],
        [
            'title' => 'FE & ME EVEN SEM 2022-23',
            'description' => '',
            'year' => '2022-23',
            'fileUrl' => 'https://vcet.edu.in/wp-content/uploads/2023/03/FE_SemII_Academic_Calendar2022-23.pdf',
            'fileName' => null,
        ],
        [
            'title' => 'FE ODD SEM 2022-23',
            'description' => '',
            'year' => '2022-23',
            'fileUrl' => 'https://vcet.edu.in/wp-content/uploads/2023/01/Academic-Calendar-Odd-Semester-2022-23-F.E.pdf',
            'fileName' => null,
        ],
    ];

    /**
     * Default dean data with preseeded content from the website.
     */
    private const DEFAULT_DEAN = [
        'name' => 'Dr. Vikas Gupta',
        'qualification' => 'Ph D (Electronics and Communication Engineering)',
        'designation' => 'Dean, Academics',
        'institution' => "Vidyavardhini's College of Engineering & Technology (VCET), Vasai.",
        'message' => "It is my pleasure to welcome you to Vidyavardhini's College of Engineering & Technology (VCET), Vasai, an institution committed to academic excellence and overall growth. At VCET, education transforms not only professional ability but also character, confidence, and responsibility.\n\nAs an autonomous institution, we have academic flexibility to build and adapt our curriculum in response to changing market expectations and emerging technology. This adaptability allows us to offer multidisciplinary electives, value-added programs, and project-based learning experiences that supplement classroom education and improve practical comprehension.\n\nOur academic methodology is underpinned by Outcome-Based Education principles, which ensure that learning outcomes are measurable, relevant, and in line with national quality requirements.\n\nWe retain a strong emphasis on academic rigor, which is reinforced by ongoing internal evaluation, transparent assessment processes, and systematic quality audits. Our faculty members use research-based teaching methods that promote critical thinking and analytical abilities. Learning at VCET goes beyond textbooks, with well-equipped laboratories, internships, field trips, and collaborative projects that provide valuable real-world experiences.\n\nOur academic culture values innovation and research. Our Innovation and Entrepreneurship initiatives, and technical groups enable students to experiment with new ideas and discover creative solutions to current problems. Participation in conferences, research publications, and patent-related projects reinforces our commitment to knowledge development and responsible innovation.\n\nIn addition, we provide training in soft skills, aptitude development, and new domains such as AI, Data Science, the Internet of Things, and robotics. This comprehensive strategy ensures that our graduates are prepared for both immediate employment and long-term professional advancement.\n\nOur Training and Placement Cell works tirelessly to establish excellent partnerships with reputable businesses across industries. Through specialized training modules, technical workshops, and mock recruiting exercises, we provide students with the confidence and competence they need to succeed in competitive selection processes. Our consistent placement record indicates the industry's trust in our students and the quality of education they get.\n\nAt VCET, we try to foster discipline, ethical responsibility, and a spirit of lifelong learning. We are devoted to developing individuals who are technically sound, socially conscious, and ready to make important contributions to society.\n\nI invite aspiring students and stakeholders to join us on this journey of development and achievement. Let us work together to create a future based on knowledge, honesty, creativity, and meaningful action.",
        'imageFileName' => 'Dr_vikas_gupta.jpeg',
    ];

    /**
     * Default OBE data with preseeded content.
     */
    private const DEFAULT_OBE = [
        'title' => 'Outcome Based Education Framework',
        'description' => "Our OBE model centers on defined Graduate Attributes (Program Outcomes - POs) aligned with national standards. The curriculum is designed backwards from these outcomes, ensuring that each course contributes measurably to student development.\n\nKey components include:\n- Program Educational Objectives (PEOs) - Long-term goals for graduates\n- Program Outcomes (POs) - Skills and competencies at graduation\n- Course Outcomes (COs) - Specific learning objectives per course\n- Continuous assessment and attainment tracking\n\nThis systematic approach ensures our graduates possess the knowledge, skills, and attitudes necessary for professional success and lifelong learning.",
        'imageFileName' => null,
    ];

    protected $fillable = [
        'program_booklets',
        'academic_calendars',
        'dean',
        'obe',
    ];

    protected function casts(): array
    {
        return [
            'program_booklets' => 'array',
            'academic_calendars' => 'array',
            'dean' => 'array',
            'obe' => 'array',
        ];
    }

    /**
     * Get the single academics record (singleton pattern).
     */
    public static function singleton(): self
    {
        return self::firstOrCreate([], [
            'program_booklets' => self::DEFAULT_PROGRAM_BOOKLETS,
            'academic_calendars' => self::DEFAULT_ACADEMIC_CALENDARS,
            'dean' => self::DEFAULT_DEAN,
            'obe' => self::DEFAULT_OBE,
        ]);
    }

    public function getProgramBookletsAttribute(mixed $value): array
    {
        return $this->resolveDocumentUrls($this->normalizeDocuments($value));
    }

    public function getAcademicCalendarsAttribute(mixed $value): array
    {
        return $this->resolveDocumentUrls($this->normalizeDocuments($value));
    }

    /**
     * Get dean data with resolved image URL.
     */
    public function getDeanAttribute(mixed $value): ?array
    {
        $data = $this->normalizeJson($value);
        
        if (empty($data)) {
            return null;
        }

        // Resolve image URL
        if (! empty($data['imageFileName'])) {
            $data['imageUrl'] = '/api/pages/academics/dean/image/' . rawurlencode($data['imageFileName']);
        } else {
            $data['imageUrl'] = null;
        }

        return $data;
    }

    /**
     * Get OBE data with resolved image URL.
     */
    public function getObeAttribute(mixed $value): ?array
    {
        $data = $this->normalizeJson($value);
        
        if (empty($data)) {
            return null;
        }

        // Resolve image URL
        if (! empty($data['imageFileName'])) {
            $data['imageUrl'] = '/api/pages/academics/obe/image/' . rawurlencode($data['imageFileName']);
        } else {
            $data['imageUrl'] = null;
        }

        return $data;
    }

    /**
     * Resolve file URLs for each document in the array.
     */
    private function resolveDocumentUrls(array $documents): array
    {
        return array_map(function ($doc) {
            if (isset($doc['fileName']) && $doc['fileName']) {
                // Use the API route for serving PDFs
                $doc['fileUrl'] = '/api/pages/academics/pdf/' . rawurlencode($doc['fileName']);
            }

            return $doc;
        }, $documents);
    }

    private function normalizeDocuments(mixed $value): array
    {
        if (is_array($value)) {
            return $value;
        }

        if (! is_string($value) || $value === '') {
            return [];
        }

        $decoded = json_decode($value, true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Normalize JSON value to array.
     */
    private function normalizeJson(mixed $value): array
    {
        if (is_array($value)) {
            return $value;
        }

        if (! is_string($value) || $value === '') {
            return [];
        }

        $decoded = json_decode($value, true);

        return is_array($decoded) ? $decoded : [];
    }

}
