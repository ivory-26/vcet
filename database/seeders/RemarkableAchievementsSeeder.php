<?php

namespace Database\Seeders;

use App\Models\Achievement;
use Illuminate\Database\Seeder;

class RemarkableAchievementsSeeder extends Seeder
{
    /**
     * Seed the 19 Remarkable Achievements displayed on the homepage.
     *
     * Image filenames match the files in:
     *   public/images/Main Page/Remarkable Acheivements/
     *
     * The path stored here is a relative web path beginning with /images/
     * so that resolveUploadedAssetUrl() on the frontend correctly prepends
     * the API origin (vcet-3vjm.onrender.com).
     */
    public function run(): void
    {
        // Clear existing achievements before re-seeding to avoid duplicates.
        Achievement::query()->truncate();

        $baseDir = '/images/Main Page/Remarkable Acheivements/';

        $achievements = [
            [
                'title'       => 'Best Faculty Award',
                'description' => 'Prof. Deepak Chaudhary won best faculty award in St.VC 2025, Coimbatore.',
                'image_url'   => $baseDir . 'Prof.Deepak_Chaudhary.png',
                'category'    => 'Faculty',
                'sort_order'  => 1,
            ],
            [
                'title'       => 'VCET KABADDI TEAM Runners Up',
                'description' => "At MIT WPU PUNE NATIONAL LEVEL 'SUMMIT' CHAMPIONSHIP 2025.",
                'image_url'   => $baseDir . 'VCET_KABADDI_TEAM_Runners_Up.png',
                'category'    => 'Sports',
                'sort_order'  => 2,
            ],
            [
                'title'       => 'Grant from AICTE',
                'description' => 'Dept. of Mechanical Engineering received Grant of ₹1 lakh from AICTE under SPICES.',
                'image_url'   => $baseDir . 'Congratulations_to_Department_of_Mechanical_Engineering_and_Team_VCET_SOLECTHON.png',
                'category'    => 'Academic',
                'sort_order'  => 3,
            ],
            [
                'title'       => 'Avishkar 2nd Rank',
                'description' => 'Avishkar secured 2nd rank, University level — WiFi-based Control System for Pond Aerators.',
                'image_url'   => $baseDir . 'Avishkar_secured_2nd_rank_final_round(University_Level.jpg',
                'category'    => 'Academic',
                'sort_order'  => 4,
            ],
            [
                'title'       => 'MoU with IITM Pune',
                'description' => 'MoU for Installation of Short-Range X-Band Polarimetric Scanning Doppler Weather Radar at VCET.',
                'image_url'   => $baseDir . 'Memorandum_of_Understanding_(MoU)_between_IITM_Pune_and_VCET.jpg',
                'category'    => 'Academic',
                'sort_order'  => 5,
            ],
            [
                'title'       => 'Team Airnova — 1st Place',
                'description' => 'SkyGlider Competition at Ascension 2025, Technex IIT (BHU) Varanasi.',
                'image_url'   => $baseDir . 'Team_Airnova_of_VCET_has_secured_1st_place_..png',
                'category'    => 'Technical',
                'sort_order'  => 6,
            ],
            [
                'title'       => 'Miss Shyamli Jadhav — SSC Officer',
                'description' => 'Selected as Officer — Short Service Commission (SSC). 2019 Passout, Mechanical.',
                'image_url'   => $baseDir . 'Congratulations_Miss_Shyamli_Jadhav,_(2019_passout)_fMechanical..png',
                'category'    => 'Alumni',
                'sort_order'  => 7,
            ],
            [
                'title'       => 'Grant of Patent Awarded',
                'description' => 'Ms. Vaishali Shirshat and Ms. Pragati Patil awarded for innovation and patent grant.',
                'image_url'   => $baseDir . 'Ms.Vaishali_Shirsath_and_Ms.Pragati_Patil..jpg',
                'category'    => 'Research',
                'sort_order'  => 8,
            ],
            [
                'title'       => 'Jitendra Prajapati — 1.06 Cr Package',
                'description' => 'Placed in Perplexity AI with a 1.06 Crore per annum package.',
                'image_url'   => $baseDir . 'Jitendra_Prajapati.jpg',
                'category'    => 'Placement',
                'sort_order'  => 9,
            ],
            [
                'title'       => '5th Time National Champion',
                'description' => '1st Prize & 9 awards at Solar EV Championship 2025, Coimbatore.',
                'image_url'   => $baseDir . '5th_Time_National_Champion.png',
                'category'    => 'Technical',
                'sort_order'  => 10,
            ],
            [
                'title'       => 'Snehal Tate & Team — 1st Prize',
                'description' => 'National Project Competition, Mumbai.',
                'image_url'   => $baseDir . 'Snehal_Tate_and_Team.png',
                'category'    => 'Technical',
                'sort_order'  => 11,
            ],
            [
                'title'       => 'Sanjeev Sharma & Team — 1st Prize',
                'description' => 'National Project Competition, Mumbai.',
                'image_url'   => $baseDir . 'Sanjeev_Sharma_&_Team.png',
                'category'    => 'Technical',
                'sort_order'  => 12,
            ],
            [
                'title'       => 'Devanshi Solanki — 3rd Place',
                'description' => 'Maharashtra State University Chess Tournament.',
                'image_url'   => $baseDir . 'Devanshi-Solanki-1.jpg',
                'category'    => 'Sports',
                'sort_order'  => 13,
            ],
            [
                'title'       => 'Team Centurion — 11th Rank',
                'description' => 'Quad Bike Design Challenge, Hyderabad.',
                'image_url'   => $baseDir . 'Team_Centurion.png',
                'category'    => 'Technical',
                'sort_order'  => 14,
            ],
            [
                'title'       => 'Tanvi Patil — 1st Place',
                'description' => 'Carrom Singles at SKREAM 2025, KJ Somaiya College.',
                'image_url'   => $baseDir . 'Tanvi_Patil_from_SE_Comps_has_Won_First_place_in_Carrom_Singles.png',
                'category'    => 'Sports',
                'sort_order'  => 15,
            ],
            [
                'title'       => 'Shreyas Pathe — Gold Medal',
                'description' => "Badminton Men's Singles & Doubles, Clara's College of Commerce, 2025.",
                'image_url'   => $baseDir . 'Shreyas_Pathe_TE_IT_won_Gold_Medal_in_Badminton_Men_s_Singles_and_Doubles.png',
                'category'    => 'Sports',
                'sort_order'  => 16,
            ],
            [
                'title'       => 'Kishor Madne — Silver Medal',
                'description' => 'Mumbai Suburban Zone II Tournament.',
                'image_url'   => $baseDir . 'Kishor_Madne_SE_IT.jpg',
                'category'    => 'Sports',
                'sort_order'  => 17,
            ],
            [
                'title'       => 'SIH 2023 Grand Finale Winner',
                'description' => 'Team Softracer IT — VCET won Smart India Hackathon 2023.',
                'image_url'   => $baseDir . 'SIH_2023_Grand_Finale.jpg',
                'category'    => 'Technical',
                'sort_order'  => 18,
            ],
            [
                'title'       => 'Palak Churi — AIU Selection',
                'description' => 'Inter University National Mallakhamb Competition 2025-26.',
                'image_url'   => $baseDir . 'Palak_Churi_TE_Comps.jpg',
                'category'    => 'Sports',
                'sort_order'  => 19,
            ],
        ];

        foreach ($achievements as $data) {
            Achievement::create([
                'title'       => $data['title'],
                'description' => $data['description'],
                'image_url'   => $data['image_url'],
                'category'    => $data['category'],
                'sort_order'  => $data['sort_order'],
                'is_active'   => true,
                'value'       => null,
            ]);
        }
    }
}
