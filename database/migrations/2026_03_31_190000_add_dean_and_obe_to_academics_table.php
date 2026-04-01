<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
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

    public function up(): void
    {
        Schema::table('academics', function (Blueprint $table) {
            $table->json('dean')->nullable()->after('academic_calendars');
            $table->json('obe')->nullable()->after('dean');
        });

        // Seed with default data
        DB::table('academics')->update([
            'dean' => json_encode(self::DEFAULT_DEAN),
            'obe' => json_encode(self::DEFAULT_OBE),
        ]);
    }

    public function down(): void
    {
        Schema::table('academics', function (Blueprint $table) {
            $table->dropColumn(['dean', 'obe']);
        });
    }
};
