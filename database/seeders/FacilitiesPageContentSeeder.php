<?php

namespace Database\Seeders;

use App\Models\PageData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class FacilitiesPageContentSeeder extends Seeder
{
    public function run(): void
    {
        $sections = $this->sections();

        foreach ($sections as $slug => $data) {
            PageData::query()->updateOrCreate(
                ['slug' => "facilities/{$slug}"],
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
            'central-computing' => [
                'slug' => 'central-computing',
                'name' => 'Central Computing Facility',
                'description' => 'Computer centre labs and staff details.',
                'stats' => [
                    ['label' => 'Total Labs', 'value' => '3'],
                    ['label' => 'Total Computers', 'value' => '119'],
                    ['label' => 'Servers', 'value' => '6'],
                ],
                'staff' => [
                    ['role' => 'Lab Incharge', 'name' => 'Mr. Amol Patil', 'desc' => 'Lab incharge of central computing.'],
                    ['role' => 'Lab Assistant', 'name' => 'Mr. Nilesh Patil', 'desc' => 'Supports daily lab operations.'],
                ],
                'labs' => [
                    [
                        'name' => 'Lab 1',
                        'pcCount' => '30',
                        'specs' => 'HP Desktop 280 G3, Core i3 7th Gen, 8 GB RAM, 1 TB SATA HDD, Windows 10',
                        'specLine' => 'Configuration (30 PCs)',
                        'image' => '/images/Faculities/Central Computing Faculity/Central Computing Facilities/c1-1024x766.png',
                        'imageUrl' => '/images/Faculities/Central Computing Faculity/Central Computing Facilities/c1-1024x766.png',
                    ],
                    [
                        'name' => 'Lab 2',
                        'pcCount' => '26',
                        'specs' => 'HP Pro 3330 MT + HP 280 G2 mix, Core i3, Windows 10/Server 2008',
                        'specLine' => '20 PCs + 6 additional systems',
                        'image' => '/images/Faculities/Central Computing Faculity/Central Computing Facilities/c2-1024x767.png',
                        'imageUrl' => '/images/Faculities/Central Computing Faculity/Central Computing Facilities/c2-1024x767.png',
                    ],
                    [
                        'name' => 'Lab 3',
                        'pcCount' => '63',
                        'specs' => 'HP Desktop 280 G3, Core i3 7th Gen, 8 GB RAM, 1 TB SATA HDD, Windows 10',
                        'specLine' => 'Configuration (63 PCs)',
                        'image' => '/images/Faculities/Central Computing Faculity/Central Computing Facilities/c3-1024x758.png',
                        'imageUrl' => '/images/Faculities/Central Computing Faculity/Central Computing Facilities/c3-1024x758.png',
                    ],
                ],
                'updatedAt' => $now,
            ],
            'counselling-cell' => [
                'slug' => 'counselling-cell',
                'name' => 'Counselling Cell',
                'description' => 'Student counselling and mentoring support.',
                'general' => [
                    'title' => 'About Counselling Cell',
                    'description' => "In today's fast-paced and competitive world, students face personal, social, academic, and career planning challenges. VCET provides professional counseling support to help students manage these challenges effectively.",
                ],
                'staff' => [
                    [
                        'name' => 'Mrs. Poonam Surange',
                        'role' => 'Institute Psychologist',
                        'desc' => 'Student counseling and guidance support.',
                        'imageUrl' => '/images/Facilities/Counseling Cell/Ms-Neha-Gharat.jpg',
                    ],
                ],
                'mentors' => [
                    ['title' => 'Orientation Program', 'description' => 'Students and parents are introduced to mentoring during orientation.'],
                    ['title' => 'Mentor Allocation', 'description' => 'Each mentor is assigned approximately 15-20 students till graduation.'],
                    ['title' => 'Record Maintenance', 'description' => 'Mentors maintain records including academics, attendance, activities, and parent interactions.'],
                ],
                'updatedAt' => $now,
            ],
            'differently-abled' => [
                'slug' => 'differently-abled',
                'name' => 'Differently-Abled Facilities',
                'description' => 'Barrier-free environment for accessibility.',
                'items' => [
                    ['name' => 'Ramp for Wheelchair', 'description' => 'Accessible ramp provided across key entry points.', 'imageUrl' => '/images/Facilities/Central Computing Facilities/Central Computing Facilities/Central_Computing_Facilities_Lab1.png'],
                    ['name' => 'Railing for Climbing Stairs', 'description' => 'Support railings across staircase sections.', 'imageUrl' => '/images/Facilities/Central Computing Facilities/Central Computing Facilities/Central_Computing_Facilities_Lab2.png'],
                    ['name' => 'Accessible Toilet (Image 1)', 'description' => 'Dedicated toilet for differently-abled users.', 'imageUrl' => '/images/Facilities/Central Computing Facilities/Central Computing Facilities/Central_Computing_Facilities_Lab3.png'],
                    ['name' => 'Accessible Toilet (Image 2)', 'description' => 'Additional accessible toilet provision.', 'imageUrl' => '/images/Facilities/Ladies Common Room/Ladies Common Room/Ladies Common Room/WhatsApp-Image-2021-12-07-at-3.07.24-PM-300x206.jpeg'],
                    ['name' => 'Lift 1 and Lift 2', 'description' => 'Lift access for movement across floors.', 'imageUrl' => '/images/Facilities/Sports & Gymkhana/Sports & Gymkhana/football.png'],
                    ['name' => 'Lift 3', 'description' => 'Additional lift support for access.', 'imageUrl' => '/images/Facilities/Sports & Gymkhana/Sports & Gymkhana/gym_2.png'],
                ],
                'updatedAt' => $now,
            ],
            'health-facilities' => [
                'slug' => 'health-facilities',
                'name' => 'Health Facilities',
                'description' => 'Student health and emergency support infrastructure.',
                'items' => [
                    ['name' => 'Health Facility 1', 'description' => 'Dedicated wellness support space.', 'imageUrl' => '/images/Facilities/Central Computing Facilities/Central Computing Facilities/Central_Computing_Facilities_Lab1.png'],
                    ['name' => 'Health Facility 2', 'description' => 'Medical support and care arrangement.', 'imageUrl' => '/images/Facilities/Central Computing Facilities/Central Computing Facilities/Central_Computing_Facilities_Lab2.png'],
                    ['name' => 'Health Facility 3', 'description' => 'Emergency-response support infrastructure.', 'imageUrl' => '/images/Facilities/Central Computing Facilities/Central Computing Facilities/Central_Computing_Facilities_Lab3.png'],
                    ['name' => 'Health Facility 4', 'description' => 'Additional wellness and first-aid support.', 'imageUrl' => '/images/Facilities/Ladies Common Room/Ladies Common Room/Ladies Common Room/WhatsApp-Image-2021-12-07-at-3.07.24-PM-300x206.jpeg'],
                ],
                'updatedAt' => $now,
            ],
            'ladies-common-room' => [
                'slug' => 'ladies-common-room',
                'name' => 'Ladies Common Room',
                'description' => 'Comfort and well-being space for girl students.',
                'general' => [
                    'title' => 'Overview',
                    'description' => 'A dedicated Ladies Common Room is available for girl students and lady faculty members, supporting relaxation, recreation, and informal discussions.',
                    'imageUrl' => '/images/Facilities/Ladies Common Room/Ladies Common Room/Ladies Common Room/WhatsApp-Image-2021-12-07-at-3.07.24-PM-300x206.jpeg',
                ],
                'activities' => [
                    ['name' => 'Reading and Knowledge Sharing', 'description' => 'Students can read books, newspapers, and informative material.', 'imageUrl' => '/images/Facilities/Ladies Common Room/Ladies Common Room/Ladies Common Room/instagram.png'],
                    ['name' => 'Indoor Activities', 'description' => 'Students can play indoor games such as table tennis and carrom.', 'imageUrl' => '/images/Facilities/Ladies Common Room/Ladies Common Room/Ladies Common Room/facebook.png'],
                    ['name' => 'Cleanliness and Maintenance', 'description' => 'The room is maintained clean and hygienic under proper supervision.', 'imageUrl' => '/images/Facilities/Ladies Common Room/Ladies Common Room/Ladies Common Room/linkedin.png'],
                    ['name' => 'Health and Support Facilities', 'description' => 'Basic medical aid and emergency support are available.', 'imageUrl' => '/images/Facilities/Ladies Common Room/Ladies Common Room/Ladies Common Room/info-1.png'],
                ],
                'updatedAt' => $now,
            ],
            'library' => [
                'slug' => 'library',
                'name' => 'Central Library',
                'description' => 'Knowledge Resource Centre.',
                'librarySections' => [
                    ['heading' => 'Reading Room', 'paragraph' => 'Monday – Saturday: 08:00 AM – 08:00 PM'],
                    ['heading' => 'Circulation Desk', 'paragraph' => 'Monday – Friday: 08:30 AM – 06:00 PM'],
                    ['heading' => 'Collection Summary', 'paragraph' => 'Comprehensive tracking of physical and digital academic assets.'],
                    ['heading' => 'E-Resources', 'paragraph' => 'Access global knowledge portals, journals, and archives.'],
                    ['heading' => 'Rules', 'paragraph' => 'Library discipline and circulation guidelines for staff and students.'],
                ],
                'stats' => [
                    ['label' => 'Total Library Books', 'value' => '33979'],
                    ['label' => 'Reference Books', 'value' => '12348'],
                    ['label' => 'E-books (Pearson)', 'value' => '97'],
                    ['label' => 'E-Journals Portfolio', 'value' => '275'],
                ],
                'facilitiesList' => [
                    'Union Catalogue of books',
                    'Union list of current periodicals',
                    'Union catalogue of periodicals',
                    'Databases of periodicals articles',
                    'CD ROM databases',
                    'Union list of video recording',
                    'Union list of sound recording',
                    'Database of theses and dissertations',
                    'Database of e-books',
                ],
                'memberships' => [
                    'The Institute of Engineers (India), Kolkata',
                    'DELNET (Developing Library Network)',
                    'IIT Bombay, Mumbai',
                    'National Digital Library',
                ],
                'rules' => [
                    'Maintain absolute silence in the premises.',
                    'Mobiles must be kept on silent mode.',
                    'Report damaged pages immediately.',
                    'Replacement of lost books within 8 days.',
                    'Standard return period is 4 working days.',
                    'Mandatory entry in visitor register.',
                ],
                'contact' => [
                    'phone' => '',
                    'email' => '',
                    'address' => 'Central Library, VCET Campus, Vasai.',
                ],
                'tabs' => [
                    ['label' => 'Overview', 'content' => 'Institutional Timing Hub'],
                    ['label' => 'Resources', 'content' => 'Collection Summary'],
                    ['label' => 'E-Resources', 'content' => 'Digital Resource Repository'],
                    ['label' => 'Facilities', 'content' => 'DELNET Resource Ecosystem'],
                    ['label' => 'Membership', 'content' => 'Institutional Memberships'],
                    ['label' => 'Committee', 'content' => 'Library Oversight Committee'],
                    ['label' => 'Rules', 'content' => 'Library Rules and Regulations'],
                    ['label' => 'Gallery', 'content' => 'Library Photo Gallery'],
                ],
                'committee' => [
                    ['name' => 'Ms. Shahista Khan', 'role' => 'Convener', 'sub' => 'AP. Electronics and Telecommunication Engineering'],
                    ['name' => 'Ms. Anagha Patil', 'role' => 'Member', 'sub' => 'AP. Information Technology'],
                    ['name' => 'Ms. Priti Vairagi', 'role' => 'Member', 'sub' => 'AP. Mechanical Engineering'],
                    ['name' => 'Mr. Arbaz Kazi', 'role' => 'Member', 'sub' => 'AP. Civil Engineering'],
                    ['name' => 'Ms. Sejal Demello', 'role' => 'Member', 'sub' => 'AP. AI & DS'],
                    ['name' => 'Ms. Krunali Vartak', 'role' => 'Member', 'sub' => 'AP. CSE DS'],
                    ['name' => 'Ms. Akshaya Prabhu', 'role' => 'Member', 'sub' => 'AP. Computer Engineering'],
                    ['name' => 'Mr. Dinesh M. Jadhav', 'role' => 'Librarian', 'sub' => 'Library Services'],
                ],
                'gallery' => [
                    ['label' => 'Gallery 1', 'imageUrl' => '/images/Facilities/Library/library/library/c1.png'],
                    ['label' => 'Gallery 2', 'imageUrl' => '/images/Facilities/Library/library/library/c2.png'],
                    ['label' => 'Gallery 3', 'imageUrl' => '/images/Facilities/Library/library/library/c3.png'],
                    ['label' => 'Gallery 4', 'imageUrl' => '/images/Facilities/Library/library/library/ims-learning-resources-squarelogo.png'],
                    ['label' => 'Gallery 5', 'imageUrl' => '/images/Facilities/Library/library/library/Higher-Studies-Website.png'],
                    ['label' => 'Gallery 6', 'imageUrl' => '/images/Facilities/Library/library/library/logo-on-white.png'],
                    ['label' => 'Gallery 7', 'imageUrl' => '/images/Facilities/Library/library/library/Placement-New.jpg'],
                    ['label' => 'Gallery 8', 'imageUrl' => '/images/Facilities/Library/library/library/Sports-Achievement1.jpg'],
                ],
                'updatedAt' => $now,
            ],
            'sports-gymkhana' => [
                'slug' => 'sports-gymkhana',
                'name' => 'Sports & Gymkhana',
                'description' => 'Sports participation, achievements, and results.',
                'sports' => [
                    ['name' => 'Overarm Cricket', 'icon' => '🏏'],
                    ['name' => 'Box Cricket', 'icon' => '🏏'],
                    ['name' => 'Kabaddi', 'icon' => '🤼'],
                    ['name' => 'Volleyball', 'icon' => '🏐'],
                    ['name' => 'Basketball', 'icon' => '🏀'],
                    ['name' => 'Throwball', 'icon' => '🏐'],
                    ['name' => 'Girls Cricket', 'icon' => '🏏'],
                    ['name' => 'Badminton', 'icon' => '🏸'],
                    ['name' => 'Footvolley', 'icon' => '⚽'],
                    ['name' => 'Chess', 'icon' => '♟️'],
                    ['name' => 'Carrom', 'icon' => '🎯'],
                    ['name' => 'Table Tennis', 'icon' => '🏓'],
                    ['name' => 'Tug of War', 'icon' => '🤝'],
                    ['name' => 'Arm-Wrestling', 'icon' => '💪'],
                    ['name' => 'Athletics', 'icon' => '🏃'],
                ],
                'achievements' => [
                    'Mr. Kishor Madane – Silver Medal – Mumbai University Intercollegiate Wrestling Competition.',
                    'Ms. Palak Churi – Gold Medal at All India Inter University Mallakhamb competition.',
                    'Mr. Om Tandel – Gold Medal – Mumbai University Intercollegiate Powerlifting Tournament.',
                    "VCET Men's Kabaddi Team – Silver Medal at ENERTIA organized by Thakur College.",
                    'Omkar Shelke – Second Prize at IISM Andheri.',
                ],
                'results' => [
                    ['year' => '2023', 'cricket' => 'Winner', 'football' => 'Semi Finalist', 'kabaddi' => 'Runner Up'],
                    ['year' => '2022', 'cricket' => 'Runner Up', 'football' => 'Quarter Finalist', 'kabaddi' => 'Winner'],
                    ['year' => '2021', 'cricket' => 'Winner', 'football' => 'Winner', 'kabaddi' => 'Winner'],
                ],
                'rules' => [
                    'Students must maintain discipline during practice and tournaments.',
                    'Sports material must be returned after use.',
                    'Participation follows institute and university sports norms.',
                ],
                'gallery' => [
                    ['label' => 'Gymkhana Facility', 'imageUrl' => '/images/Facilities/Sports & Gymkhana/Sports & Gymkhana/gym_2.png'],
                    ['label' => 'Sports Ground', 'imageUrl' => '/images/Facilities/Sports & Gymkhana/Sports & Gymkhana/football.png'],
                    ['label' => 'Competition 1', 'imageUrl' => '/images/Facilities/Sports & Gymkhana/Sports & Gymkhana/Sports-Achievement1.jpg'],
                    ['label' => 'Competition 2', 'imageUrl' => '/images/Facilities/Sports & Gymkhana/Sports & Gymkhana/Sports-Achievement2.jpg'],
                    ['label' => 'Competition 3', 'imageUrl' => '/images/Facilities/Sports & Gymkhana/Sports & Gymkhana/Sports-Achievement3.jpg'],
                    ['label' => 'Competition 4', 'imageUrl' => '/images/Facilities/Sports & Gymkhana/Sports & Gymkhana/Sports-Achievement4-768x1024.jpg'],
                    ['label' => 'Competition 5', 'imageUrl' => '/images/Facilities/Sports & Gymkhana/Sports & Gymkhana/Sports-Achievement5-300x215.jpg'],
                    ['label' => 'Competition 6', 'imageUrl' => '/images/Facilities/Sports & Gymkhana/Sports & Gymkhana/Sports-Achievement6.jpg'],
                ],
                'updatedAt' => $now,
            ],
        ];
    }
}

