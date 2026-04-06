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
                    'description' => 'The purpose of the counseling cell is to assist students in dealing with their problems and enable them to resolve their issues independently. The vision of the
counseling cell is to create a positive environment within the institute and enable individuals to contribute effectively to the organization and the community.

The counseling services are provided at both individual and group levels, including orientation sessions and life skills training. The duration of counseling sessions
depends on the nature and complexity of the problem.',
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
                    ['title' => 'Orientation Program', 'description' => 'During the orientation programme, first year and direct second year students are introduced to the mentoring system.'],
                    ['title' => 'Parent Orientation', 'description' => 'Parents of newly admitted students are also oriented about the mentoring system.'],
                    ['title' => 'Mentor Allocation', 'description' => 'Each mentor is assigned approximately 15-20 students.'],
                    ['title' => 'Continuity Till Graduation', 'description' => 'The mentor continues guiding the students until their graduation.'],
                    ['title' => 'Record Maintenance', 'description' => 'The mentor maintains a record book for each student.'],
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
                'additionalAmenities' => [
                    ['name' => 'Dressing Corner', 'description' => 'A dedicated space for students to freshen up comfortably during the day.', 'imageUrl' => '/images/Facilities/Ladies Common Room/Ladies Common Room/Ladies Common Room/instagram.png'],
                    ['name' => 'Toiletries', 'description' => 'Basic hygiene essentials are made available for convenience and well-being.', 'imageUrl' => '/images/Facilities/Ladies Common Room/Ladies Common Room/Ladies Common Room/facebook.png'],
                    ['name' => 'Large Mirror', 'description' => 'A full-size mirror is provided as part of the refreshment and dressing area.', 'imageUrl' => '/images/Facilities/Ladies Common Room/Ladies Common Room/Ladies Common Room/linkedin.png'],
                    ['name' => 'Comfortable Seating Space', 'description' => 'Well-arranged seating supports relaxation, interaction, and short breaks.', 'imageUrl' => '/images/Facilities/Ladies Common Room/Ladies Common Room/Ladies Common Room/info-1.png'],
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
                    ['label' => 'Total no of Library Book', 'value' => '33979', 'vendor' => 'Internal Archive'],
                    ['label' => 'Total no of Reference books', 'value' => '12348', 'vendor' => 'Scholarly Division'],
                    ['label' => 'E-books for perpetual access', 'value' => '97', 'vendor' => 'Pearson Education'],
                    ['label' => 'E-Journals Portfolio', 'value' => '275', 'vendor' => 'Science Direct'],
                    ['label' => 'Printed Magazines and Journals', 'value' => '51', 'vendor' => 'Global Periodicals'],
                    ['label' => 'Popular Academic Magazines', 'value' => '12', 'vendor' => 'Newsstand'],
                    ['label' => 'Leading News Papers', 'value' => '12', 'vendor' => 'Multi-lingual'],
                ],
                'eResources' => [
                    ['title' => 'Person India Education Pvt. Ltd.', 'desc' => 'Comprehensive E-Books access for curriculum-mapped academic titles.', 'value' => '97 E-Books'],
                    ['title' => 'Elsevier and Science Direct', 'desc' => 'Global premium technical journals and peer-reviewed research papers.', 'value' => '275 E-journals'],
                    ['title' => 'IETL Magazines and Journals', 'desc' => 'Specialized engineering publications and industrial periodicals.', 'value' => '03 E-journals'],
                    ['title' => 'DELNET Institutional Hub', 'desc' => 'Inter-Library loan and massive shared e-resources network.', 'value' => 'IIL Access'],
                    ['title' => 'Library WEBOPAC Portal', 'desc' => 'Real-time college book catalogue accessible on the Intranet.', 'value' => '33979 Catalogue'],
                    ['title' => 'The Institute of Engineers (IEI)', 'desc' => 'Direct portal to IEI library and technical engineering databases.', 'value' => '05 E-Journals'],
                ],
                'delnetFacilities' => [
                    ['label' => 'Union Catalogue of books', 'value' => '26661564'],
                    ['label' => 'Union list of current periodicals', 'value' => '37847'],
                    ['label' => 'Union catalogue of Periodicals', 'value' => '20235'],
                    ['label' => 'Databases of Periodicals Articles', 'value' => '984809'],
                    ['label' => 'CD ROM databases', 'value' => '61750'],
                    ['label' => 'Union list of Video Recording', 'value' => '6000'],
                    ['label' => 'Union list of Sound Recording', 'value' => '1025'],
                    ['label' => 'Database of Theses and Dissertations', 'value' => '1025'],
                    ['label' => 'Data base of E-books', 'value' => '1613'],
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
                    ['title' => 'The Institute of Engineers (India), Kolkata', 'desc' => 'Lifetime Membership providing access to world-class engineering journals.', 'loc' => 'Kolkata'],
                    ['title' => 'DELNET (Developing Library Network)', 'desc' => 'Comprehensive Inter-Library loan and massive shared e-resources network.', 'loc' => 'New Delhi'],
                    ['title' => 'IIT Bombay, Mumbai', 'desc' => 'Direct resource sharing and knowledge exchange membership.', 'loc' => 'Mumbai'],
                    ['title' => 'National Digital Library', 'desc' => 'Massive open-source warehouse of digital resources and books.', 'loc' => 'National'],
                ],
                'staffRules' => [
                    'Maintain absolute silence in the premises.',
                    'Mobiles must be kept on silent mode.',
                    'Privileged access to books, magazines, and archives.',
                    'Report any defects or missing pages immediately.',
                    'Replacement of lost books within 8 days.',
                    'Audit Limit: Teaching (10) | Non-Teaching (02)',
                    'Access to full digital library repository.',
                    'Personal laptops are restricted in digital areas.',
                    'Handle all academic assets with extreme care.',
                    'Standard return period is 4 working days.',
                    'Mandatory entry in visitor register.',
                ],
                'studentRules' => [
                    'Absolute silence in library premises',
                    'Mobiles must be kept on silent mode',
                    'Use of home-issue facility for books',
                    'Full digital library repository access',
                    'Standard weekly borrowing privileges',
                    'One-day reference access for archives',
                    'Ethical academic asset handling',
                    'Mandatory entry in library registries',
                    'SC/ST specific book bank portal',
                    'Replacement of lost/damaged materials',
                    'Digital activity and research logging',
                    'No personal laptops in digital zones',
                    'Report damaged pages immediately',
                ],
                'fines' => [
                    ['period' => '1–7 Days Delay', 'amount' => 'Rs. 2 / Day'],
                    ['period' => 'Above 7 Days', 'amount' => 'Rs. 10 / Day'],
                    ['period' => '1–14 Days Delay', 'amount' => 'Suspension for One Month'],
                    ['period' => '14+ Days Delay', 'amount' => 'Suspension for Entire Semester'],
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
                'convener' => [
                    'name' => 'Ms. Shahista Khan',
                    'role' => 'Convener',
                    'sub' => 'AP. Electronics and Telecommunication Engineering',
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
