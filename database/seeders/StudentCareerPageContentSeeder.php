<?php

namespace Database\Seeders;

use App\Models\PageData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class StudentCareerPageContentSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->sections() as $slug => $data) {
            PageData::query()->updateOrCreate(
                ['slug' => "student-career/{$slug}"],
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

        $sections = [
            'cultural-committee' => [
                'slug' => 'cultural-committee',
                'hInsta' => 'https://www.instagram.com/vcetstudentscouncil?igsh=MTVjamlqaWNrbnIzbg==',
                'events' => [
                    [
                        'title' => 'FE Orientation',
                        'desc' => 'A formal meet is arranged for the FE students where in the convoluted domains pertaining to academics by means of an elaborate overview of the engineering curriculum. An informal orientation is organized by Students\' Council where the freshers are imparted with few tips and tricks to tackle both academics as well as extra-curricular. The students are informed about the various clubs and committees within the college and the events that they participate in and conduct.',
                    ],
                    [
                        'title' => 'Fresher\'s Party',
                        'desc' => 'Fresher\'s Party\' the first event for the first-year students is hosted by Students\' Council at its apex grandeur and elaboration. The day is marked with pulsating enthusiasm, excitement, and anticipation among all the FE Students. Every year a theme is decided and title for Mr. and Ms. Freshers are announced too. Various games and activities are organized wherein the first-year students participate and enjoy to their fullest.',
                    ],
                    [
                        'title' => 'Teacher\'s Day',
                        'desc' => '5th September marks the Birth Anniversary of our former President and renowed teacher Dr. Sarwapalli Radhakrishnan. On this occasion Students\' Council hosts Teacher\'s Day celebration keeping up with tradition of VCET, the teachers are welcomed with a rose and a card along with countless number of wishes. The celebration is scheduled in the evening and all the teaching and non-teaching staff are cordially invited for the same.',
                    ],
                    [
                        'title' => 'Garba Night',
                        'desc' => 'The auspicious festival of Navratri is celebrated by the staffs and students of VCET with great fever and enthusiasm. The event begins with worshipping of Goddess Durga by our Principal, after which the students and teachers dance to the upbeat and traditional Garba tunes played by the DJ. Students dress up beautifully and enjoy the beats with their synchronous and energetic Garba moves.',
                    ],
                    [
                        'title' => 'CL MEET',
                        'desc' => 'The Contingent Leaders (CL) Meet is a pre-event gathering conducted before the annual college cultural fest, Zeal. During this meet, contingent leaders from various colleges across Mumbai come together to foster collaboration and camaraderie. The primary aim of the CL Meet is to publicize Zeal, ensuring wide participation and generating excitement for the upcoming cultural fest.',
                    ],
                    [
                        'title' => 'Zeal',
                        'desc' => 'The Students\' Council then begins preparing for the most anticipated cultural fest, that is ZEAL. When it comes to cultural uplifting, Zeal is certainly one of the highlights of our college. From brainstorming ideas to watching the live streams of ZEAL is an experience that every Students\' Council member will never forget.',
                    ],
                    [
                        'title' => 'BE Farewell',
                        'desc' => 'With Zeal being on extravaganza of energy, enthusiasm, and electrifying aura to be in, the cherry on the cake for the Students Council is the BE Farewell. The BE Farewell witnesses an over enthusiastic crowd who with their presence make the atmosphere a heavenly space. The BEs dance and groove their hearts out to the electrifying beats of the DJ and enjoy to their fullest.',
                    ],
                ],
                'gallery' => [
                    [
                        'img' => '/images/student-life/cultural-committee/gallery-01.jpg',
                    ],
                    [
                        'img' => '/images/student-life/cultural-committee/gallery-02.jpg',
                    ],
                    [
                        'img' => '/images/student-life/cultural-committee/gallery-03.jpg',
                    ],
                    [
                        'img' => '/images/student-life/cultural-committee/gallery-04.jpg',
                    ],
                    [
                        'img' => '/images/student-life/cultural-committee/gallery-05.jpg',
                    ],
                    [
                        'img' => '/images/student-life/cultural-committee/gallery-06.jpg',
                    ],
                    [
                        'img' => '/images/student-life/cultural-committee/gallery-07.jpg',
                    ],
                    [
                        'img' => '/images/student-life/cultural-committee/gallery-08.jpg',
                    ],
                ],
                'teamYear' => '2025-26',
                'team' => [
                    [
                        'pos' => 'General Secretary',
                        'name' => 'Mr. Jayesh Solminde',
                        'dept' => 'COMPS',
                    ],
                    [
                        'pos' => 'Treasurer',
                        'name' => 'Mr. Rutwoj Acharya',
                        'dept' => 'IT',
                    ],
                    [
                        'pos' => 'Deputy General Secretary',
                        'name' => 'Mr. Manav Nivate',
                        'dept' => 'MECH',
                    ],
                    [
                        'pos' => 'Cultural Secretary',
                        'name' => 'Ms. Arya Sable',
                        'dept' => 'IT',
                    ],
                    [
                        'pos' => 'Joint Cultural Secretary',
                        'name' => 'Ms. Tanvi Prabhudesai',
                        'dept' => 'COMPS',
                    ],
                    [
                        'pos' => 'Joint Cultural Secretary',
                        'name' => 'Mr. Aditya Bawane',
                        'dept' => 'IT',
                    ],
                    [
                        'pos' => 'Joint Cultural Secretary',
                        'name' => 'Ms. Shreya Wankhede',
                        'dept' => 'AIDS',
                    ],
                    [
                        'pos' => 'Joint Cultural Secretary',
                        'name' => 'Mr. Kashyap Jethwa',
                        'dept' => 'COMPS',
                    ],
                    [
                        'pos' => 'Technical Head',
                        'name' => 'Mr. Vishal Mane',
                        'dept' => 'COMPS',
                    ],
                    [
                        'pos' => 'Technical Head',
                        'name' => 'Mr. Kartik Sangle',
                        'dept' => 'COMPS',
                    ],
                    [
                        'pos' => 'Sponsorship Head',
                        'name' => 'Mr. Saurabhsingh Pardeshi',
                        'dept' => 'AIDS',
                    ],
                    [
                        'pos' => 'Creative Head',
                        'name' => 'Mr. Pranav Rewale',
                        'dept' => 'COMPS',
                    ],
                ],
            ],
            'sports-committee' => [
                'slug' => 'sports-committee',
                'hInsta' => 'https://www.instagram.com/avahan_vcet/',
                'hPdf' => '/pdfs/Studentlife@vcet/Extra-curricularActivities/StudentCouncil/SportsCommittee/Avahan-List.pdf',
                'events' => [
                    [
                        'title' => 'FE Induction Program',
                        'desc' => 'The Sports Committee leads the Induction program, promoting personal growth through sports. The primary goal of this program is to inspire newcomers to actively participate in various activities, fostering vital life skills like communication, leadership, and teamwork. The program also organizes regular training sessions and workshops to hone skills and foster a spirit of healthy competition among students.',
                    ],
                    [
                        'title' => 'AVAHAN',
                        'desc' => 'Our annual inter-college sports festival, AVAHAN, embodies sportsmanship, enthusiasm, and skill. It is an intra and inter collegiate sports event which lasts for 15 days where all the students get to bring up their inner sportsmanship and showcase their talent. The atmosphere is filled with zest and cheers. This event includes sports activities like tug of war, box cricket, football, chess, carrom, table tennis, volleyball, throwball, badminton and many more igniting excitement among VCET students.',
                    ],
                ],
                'gallery' => [
                    [
                        'img' => '/images/student-life/sports-committee/gallery-01.jpg',
                    ],
                    [
                        'img' => '/images/student-life/sports-committee/gallery-02.jpg',
                    ],
                    [
                        'img' => '/images/student-life/sports-committee/gallery-03.jpg',
                    ],
                    [
                        'img' => '/images/student-life/sports-committee/gallery-04.jpg',
                    ],
                    [
                        'img' => '/images/student-life/sports-committee/gallery-05.jpg',
                    ],
                    [
                        'img' => '/images/student-life/sports-committee/gallery-06.jpg',
                    ],
                    [
                        'img' => '/images/student-life/sports-committee/gallery-07.jpg',
                    ],
                    [
                        'img' => '/images/student-life/sports-committee/gallery-08.jpg',
                    ],
                    [
                        'img' => '/images/student-life/sports-committee/gallery-09.jpg',
                    ],
                ],
                'pdfTitle' => 'Sports Student Committee',
                'teamYear' => '2025-26',
                'team' => [
                    [
                        'pos' => 'Sports Secretary',
                        'name' => 'Dhruv Gharat',
                    ],
                    [
                        'pos' => 'Joint Sports Secretary',
                        'name' => 'Paras Jadhav',
                    ],
                    [
                        'pos' => 'Treasurer',
                        'name' => 'Aditya Shete',
                    ],
                    [
                        'pos' => 'Deputy Sports Secretary',
                        'name' => 'Arya Vartak',
                    ],
                    [
                        'pos' => 'Deputy Sports Secretary',
                        'name' => 'Yash Patil',
                    ],
                    [
                        'pos' => 'Deputy Sports Secretary',
                        'name' => 'Gargi Betawadkar',
                    ],
                    [
                        'pos' => 'Deputy Sports Secretary',
                        'name' => 'Aditi Rasal',
                    ],
                    [
                        'pos' => 'Organizing Head',
                        'name' => 'Atharva Chavan',
                    ],
                    [
                        'pos' => 'Organizing Head',
                        'name' => 'Omkar Atre',
                    ],
                    [
                        'pos' => 'Organizing Head',
                        'name' => 'Ankita Yadav',
                    ],
                ],
            ],
            'literati' => [
                'slug' => 'literati',
                'hInsta' => 'https://www.instagram.com/literativcet?igsh=Ym9sZzU1NjI3eGZ4',
                'events' => [
                    [
                        'title' => 'Inauguration Of \'VISTA\'',
                        'desc' => 'We start our year with publishing our annual college magazine VISTA which is inaugurated by our Principal. VISTA is our annual college magazine, which consists of articles, letters, poems written by our very own college students which motivate our young talent. The magazine is inaugurated by our Principal, followed by a small competition for the students to kick start their year. These magazines are then distributed to the entire college.',
                    ],
                    [
                        'title' => 'VCET Podcast Powered By LITERATI',
                        'desc' => 'VCET Podcast powered by Literati is the latest venture by the team of Literati 2019. Famous personalities from different walks of life are invited to share their life experience which are inspiring and informative. Sharing their advice and life lessons and entertaining us with their fun life experiences, we invite over 12 guests.',
                    ],
                    [
                        'title' => 'Unscripted - Extempore',
                        'desc' => 'Extempore is a speech competition where the topics are given on the spot so the students have to give their best in a limited period of time. This event never fails to leave the audience speechless as they witness the great speakers unleash themselves to bring out the artist in them. This event brings out some of the most creative people from the students of VCET.',
                    ],
                    [
                        'title' => 'Marathi and Hindi Kavi Sammelan',
                        'desc' => 'Marathi and Hindi Kavi Sammelan are two poetry recitation competition which are hosted consecutively. These competitions motivate our young and skilled poets to express their self written or other famous poems on stage. This helps them in facing the crowd and builds their confidence. The competition brings out some of the finest poets in the college and their creations are music to ears.',
                    ],
                    [
                        'title' => 'Faceoff',
                        'desc' => 'The college hosts an interdepartmental debate competition, elevating the debate discourse to new heights and marking a proud achievement for the institution. Teams from all departments compete, with representatives chosen based on their abilities by departmental judges from the winners of internal debates.',
                    ],
                    [
                        'title' => 'Lit Fest',
                        'desc' => 'Lit Fest is an one week literature festival. The event consist of many subevents namely : Writing Prompt, Literature Quiz, Dialogue writing, Look into the book & Choose your anime. Students actively take part through online submissions. The committee keeps on adding new competition and games every year to make it more fascinating.',
                    ],
                    [
                        'title' => 'Marathi Bhasha Diwas',
                        'desc' => 'This propitious event is organized for the teaching as well as non teaching staff of VCET to celebrate the glory of our beautiful Maharashtrian culture. The inter-departmental teams vigorously show their competitive spirits to win the various competition in marathi language like extempore, guess the marathi word for the given english word and many such fun games.',
                    ],
                ],
                'gallery' => [
                    [
                        'img' => '/images/student-life/literati/gallery-01.jpg',
                    ],
                    [
                        'img' => '/images/student-life/literati/gallery-02.jpg',
                    ],
                    [
                        'img' => '/images/student-life/literati/gallery-03.jpg',
                    ],
                    [
                        'img' => '/images/student-life/literati/gallery-04.jpg',
                    ],
                    [
                        'img' => '/images/student-life/literati/gallery-05.jpg',
                    ],
                    [
                        'img' => '/images/student-life/literati/gallery-06.jpg',
                    ],
                    [
                        'img' => '/images/student-life/literati/gallery-07.jpg',
                    ],
                    [
                        'img' => '/images/student-life/literati/gallery-08.jpg',
                    ],
                    [
                        'img' => '/images/student-life/literati/gallery-09.jpg',
                    ],
                ],
                'cName' => 'Dr. Swati Varma',
                'cDept' => 'Computer Engineering',
                'cMail' => 'swati.saigaonkar@vcet.edu.in',
                'teamYear' => '2025-26',
                'team' => [
                    [
                        'pos' => 'Chairperson',
                        'name' => 'Adithya Jayakumar',
                    ],
                    [
                        'pos' => 'Co-Chairperson',
                        'name' => 'Siddharth Chakravarty',
                    ],
                    [
                        'pos' => 'Co-Chairperson',
                        'name' => 'Preeti Prajapati',
                    ],
                    [
                        'pos' => 'Treasurer',
                        'name' => 'Krithik Pandey',
                    ],
                    [
                        'pos' => 'Secretary',
                        'name' => 'Rutuja Pednekar',
                    ],
                    [
                        'pos' => 'Organising Head',
                        'name' => 'Raj Mor',
                    ],
                    [
                        'pos' => 'Organising Head',
                        'name' => 'Jay Patil',
                    ],
                    [
                        'pos' => 'Admin Head',
                        'name' => 'Sumit Mali',
                    ],
                    [
                        'pos' => 'Admin Head',
                        'name' => 'Tushar Rathod',
                    ],
                    [
                        'pos' => 'Editorial Head',
                        'name' => 'Rutuja Gadhave',
                    ],
                    [
                        'pos' => 'Editorial Head',
                        'name' => 'Wajiha Kulsum',
                    ],
                    [
                        'pos' => 'Editorial Head',
                        'name' => 'Jyoti Dhangada',
                    ],
                ],
                'magazines' => [
                    [
                        'title' => 'VISTA 2024',
                        'pdf' => '/pdfs/Studentlife@vcet/Extra-curricularActivities/StudentCouncil/Literati/VISTA24-PratibimbLow-Quality.pdf',
                    ],
                    [
                        'title' => 'VISTA 2023',
                        'pdf' => '/pdfs/Studentlife@vcet/Extra-curricularActivities/StudentCouncil/Literati/Vista_23_Ekam(final).pdf',
                    ],
                    [
                        'title' => 'VISTA 2022',
                        'pdf' => '/pdfs/Studentlife@vcet/Extra-curricularActivities/StudentCouncil/Literati/VISTA_22_Atraaf.pdf',
                    ],
                    [
                        'title' => 'VISTA 2021',
                        'pdf' => '/pdfs/Studentlife@vcet/Extra-curricularActivities/StudentCouncil/Literati/Vista21-Allagi.pdf',
                    ],
                    [
                        'title' => 'VISTA 2020',
                        'pdf' => '/pdfs/Studentlife@vcet/Extra-curricularActivities/StudentCouncil/Literati/VISTA-2020.pdf',
                    ],
                ],
            ],
            'nss' => [
                'slug' => 'nss',
                'instaUrl' => 'https://www.instagram.com/nss_vcet?igsh=MWx3YzIyZTBuenZxcw==',
                'events' => [
                    [
                        'title' => 'Mega Donation',
                        'desc' => 'The NSS-Udaan Committee of Vidyavardhini\'s College organized a week-long clothes donation drive between September 27th and October 6th. Students, faculty, and staff generously donated clothes, exceeding the drive\'s goal of providing for the underprivileged in the community. The success of the drive motivated the NSS-Udaan Committee to organize similar events in the future.',
                    ],
                    [
                        'title' => 'WALKATHON',
                        'desc' => 'The NSS Unit of Vidyavardhini\'s College of Engineering and Technology, Vasai(W), participated in a walkathon organized by Brahma Kumaris for road safety awareness. Starting from Swaminarayan Mandir in Vasai, the event featured speeches by chief guests and a police officer. Volunteers joined people of all ages in chanting slogan \'Sadak Suraksha, Jeevan Raksha\'.',
                    ],
                    [
                        'title' => 'BLOOD DONATION',
                        'desc' => 'NSS Committee of Vidyavardhini\'s College of Engineering and Technology, in collaboration with the Leo Club of Vasai, organized a successful Blood Donation Camp on October 11th, 2023, at the college campus. The event gathered 152 units of blood, thanks to enthusiastic volunteers who efficiently managed hospitality, registration, and donor care.',
                    ],
                    [
                        'title' => 'Mega Donation Distribution',
                        'desc' => 'The NSS unit of Vidyavardhini\'s College organized a Mega Donation Drive to promote social responsibility and help the underprivileged. Students collected clothing, blankets, and food items which were donated to Maratha Life Foundation. A retired military officer spoke to the volunteers about discipline, compassion, and service.',
                    ],
                    [
                        'title' => 'Water Conservation Rally',
                        'desc' => 'The NSS Unit of VCET participated in a \'Water Conservation Rally\' on August 11, 2023, organized by the Vasai-Virar Municipal Corporation as part of the \'Jal Shakti Abhiyan.\' The rally aimed to raise awareness about rainwater conservation. Participants marched with banners and posters.',
                    ],
                    [
                        'title' => 'Jignyasa & Aakaar',
                        'desc' => 'The Ek Bharat Shreshta Bharat Committee hosted a Ganesh Idol Making Competition with Odishian influences, followed by Jignyasa 2.0, a Cultural Quiz Event. Mr. Narendra Kadam judged the entries for cultural authenticity, concluding with a prize ceremony and the principal\'s commendation on September 13, 2023.',
                    ],
                    [
                        'title' => 'Unity Day',
                        'desc' => 'The NSS Unit of VCET celebrated Unity Day on October 31, 2023, honoring Sardar Vallabhbhai Patel\'s birth anniversary. Volunteers took the \'Rashtriya Ekta Diwas Pledge\' emphasizing unity, integrity, and India\'s cultural diversity. The pledge ceremony concluded with a renewed commitment to national unity.',
                    ],
                    [
                        'title' => 'Yoga Day',
                        'desc' => 'On June 21, 2023, VCET celebrated International Yoga Day with enthusiasm, aiming to promote physical and mental well-being. Led by experienced instructors, participants engaged in invigorating asanas and breathing exercises, fostering inner peace and unity.',
                    ],
                    [
                        'title' => 'REPUBLIC DAY',
                        'desc' => 'The Republic Day celebration at Vidyavardhini College Of Engineering And Technology featured Dr. Harish Vankudre Sir as chief guest. The event began with flag hoisting and the national anthem. An NSS-organized street play addressed societal discriminations, followed by a march past.',
                    ],
                    [
                        'title' => 'SHRAMDAAN',
                        'desc' => 'The NSS Unit of Vidyavardhini\'s College of Engineering and Technology participated in a Shramdaan event on October 1, 2023, organized by VVMC Municipality. Students joined others at Vasai West Station to clean nearby roads, parks, and public spaces, promoting civic responsibility and environmental care.',
                    ],
                    [
                        'title' => 'Electoral Literacy Club',
                        'desc' => 'The NSS Unit of Vidyavardhini\'s College of Engineering and Technology organized an Electoral Literacy Program to raise awareness about citizens\' electoral rights. Students showcased their dedication through a traditional Marathi ballad performance, emphasizing the importance of voting.',
                    ],
                    [
                        'title' => 'Leadership Training Program',
                        'desc' => 'The NSS Leadership Training Program organised by Viva College emphasized leadership and social responsibility for Vidyavardhini\'s College of Engineering and Technology students. They gained insights through talks, activities, and NGO visits, fostering teamwork and creativity.',
                    ],
                ],
                'gallery' => [
                    [
                        'img' => '/images/StudentLife/Extra-curricular-activities/Student_council/NSS/Gallery/NSS1.PNG',
                    ],
                    [
                        'img' => '/images/StudentLife/Extra-curricular-activities/Student_council/NSS/Gallery/NSS2.PNG',
                    ],
                    [
                        'img' => '/images/StudentLife/Extra-curricular-activities/Student_council/NSS/Gallery/NSS3.PNG',
                    ],
                    [
                        'img' => '/images/StudentLife/Extra-curricular-activities/Student_council/NSS/Gallery/NSS4.PNG',
                    ],
                    [
                        'img' => '/images/StudentLife/Extra-curricular-activities/Student_council/NSS/Gallery/NSS5.PNG',
                    ],
                    [
                        'img' => '/images/StudentLife/Extra-curricular-activities/Student_council/NSS/Gallery/NSS6.PNG',
                    ],
                    [
                        'img' => '/images/StudentLife/Extra-curricular-activities/Student_council/NSS/Gallery/NSS7.PNG',
                    ],
                    [
                        'img' => '/images/StudentLife/Extra-curricular-activities/Student_council/NSS/Gallery/NSS8.PNG',
                    ],
                    [
                        'img' => '/images/StudentLife/Extra-curricular-activities/Student_council/NSS/Gallery/NSS9.PNG',
                    ],
                    [
                        'img' => '/images/StudentLife/Extra-curricular-activities/Student_council/NSS/Gallery/NSS10.PNG',
                    ],
                    [
                        'img' => '/images/StudentLife/Extra-curricular-activities/Student_council/NSS/Gallery/NSS11.PNG',
                    ],
                    [
                        'img' => '/images/StudentLife/Extra-curricular-activities/Student_council/NSS/Gallery/NSS12.PNG',
                    ],
                    [
                        'img' => '/images/StudentLife/Extra-curricular-activities/Student_council/NSS/Gallery/NSS13.PNG',
                    ],
                    [
                        'img' => '/images/StudentLife/Extra-curricular-activities/Student_council/NSS/Gallery/NSS14.PNG',
                    ],
                    [
                        'img' => '/images/StudentLife/Extra-curricular-activities/Student_council/NSS/Gallery/NSS15.PNG',
                    ],
                    [
                        'img' => '/images/StudentLife/Extra-curricular-activities/Student_council/NSS/Gallery/NSS16.PNG',
                    ],
                    [
                        'img' => '/images/StudentLife/Extra-curricular-activities/Student_council/NSS/Gallery/NSS17.PNG',
                    ],
                    [
                        'img' => '/images/StudentLife/Extra-curricular-activities/Student_council/NSS/Gallery/NSS18.PNG',
                    ],
                    [
                        'img' => '/images/StudentLife/Extra-curricular-activities/Student_council/NSS/Gallery/NSS19.PNG',
                    ],
                ],
                'cName' => 'Dr. Pradip Gulbhile',
                'cDept' => 'FE Engineering',
                'cMail' => 'pradip.gulbhile@vcet.edu.in',
                'cPhone' => '+91 9970042379',
                'staff' => [
                    [
                        'pos' => 'Co-ordinator',
                        'name' => 'Dr. Pradip Gulbhile',
                        'dept' => 'FE Engineering',
                    ],
                    [
                        'pos' => 'Member',
                        'name' => 'Mr. Dipak Choudhari',
                        'dept' => 'Mechanical Engineering',
                    ],
                    [
                        'pos' => 'Member',
                        'name' => 'Mr. Vikrant Agaskar',
                        'dept' => 'Computer Engineering',
                    ],
                    [
                        'pos' => 'Member',
                        'name' => 'Mr. Yogesh Pingle',
                        'dept' => 'Computer Sci & Engg. (Data Science)',
                    ],
                    [
                        'pos' => 'Member',
                        'name' => 'Mr. Sainath Patil',
                        'dept' => 'INFT Engineering',
                    ],
                    [
                        'pos' => 'Member',
                        'name' => 'Mrs. Smita Jawale',
                        'dept' => 'Computer Engineering',
                    ],
                    [
                        'pos' => 'Member',
                        'name' => 'Mrs. Sandhya Supalkar',
                        'dept' => 'EXTC Engineering',
                    ],
                    [
                        'pos' => 'Member',
                        'name' => 'Mr. Arbaz Kazi',
                        'dept' => 'Civil Engineering',
                    ],
                    [
                        'pos' => 'Member',
                        'name' => 'Ms. Komai Champanerkar',
                        'dept' => 'Computer Sci & Engg. (Data Science)',
                    ],
                    [
                        'pos' => 'Member',
                        'name' => 'Mr. Prasad Thakur',
                        'dept' => 'Administration',
                    ],
                ],
                'teamYear' => '2024-25',
                'studs' => [
                    [
                        'pos' => 'NSS Leader',
                        'name' => 'Mr. Suryanarayan Choudhury',
                    ],
                    [
                        'pos' => 'Udaan President',
                        'name' => 'Ms. Divya Desai',
                    ],
                    [
                        'pos' => 'Secretary',
                        'name' => 'Ms. Tejal Mendhe',
                    ],
                    [
                        'pos' => 'Secretary',
                        'name' => 'Ms. Prachi Shah',
                    ],
                    [
                        'pos' => 'Treasurer',
                        'name' => 'Ms. Paarth Baradia',
                    ],
                    [
                        'pos' => 'Treasurer',
                        'name' => 'Ms. Devharsh Jha',
                    ],
                    [
                        'pos' => 'Documentation Head',
                        'name' => 'Mr. Sahil Kulabkar',
                    ],
                    [
                        'pos' => 'Documentation Head',
                        'name' => 'Mr. Saurabh Patil',
                    ],
                ],
                'instaLab' => 'NSS Instagram',
            ],
            'ebsb' => [
                'slug' => 'ebsb',
                'events' => [
                    [
                        'title' => 'Quiz on India\'s Culture',
                        'desc' => 'For this competition students from different branches form a group. The questions asked for this competition were based on the geographical, cultural, historical and various other aspects of our nation. Event was of total 5 rounds where teams were ranked on the number of correct questions answered. Finally the winning team was awarded with exciting cash vouchers.',
                    ],
                    [
                        'title' => 'JAM',
                        'desc' => 'JAM is an elocutionary competition where each contestant had a timer set for 1 min and had to speak on an unplanned given topic. The criteria of jam are no hesitation, no deviation, no repetition. College professors were invited as judges to boost the confidence of the participants on their performances.',
                    ],
                    [
                        'title' => 'Poster Making Competition',
                        'desc' => 'An event organized by EBSB Committee which provided the participants with a chance to display their artistic skills by illustrating cultural, geographical and various facets of the Indian State through their handmade posters. Through this event the participants were able to provide information and emphasize the unique qualities of Indian States.',
                    ],
                ],
                'gallery' => [
                    [
                        'img' => '/images/student-life/ebsb/gallery-01.jpg',
                    ],
                    [
                        'img' => '/images/student-life/ebsb/gallery-02.jpg',
                    ],
                    [
                        'img' => '/images/student-life/ebsb/gallery-03.jpg',
                    ],
                    [
                        'img' => '/images/student-life/ebsb/gallery-04.jpg',
                    ],
                    [
                        'img' => '/images/student-life/ebsb/gallery-05.jpg',
                    ],
                    [
                        'img' => '/images/student-life/ebsb/gallery-06.jpg',
                    ],
                    [
                        'img' => '/images/student-life/ebsb/gallery-07.jpg',
                    ],
                    [
                        'img' => '/images/student-life/ebsb/gallery-08.jpg',
                    ],
                    [
                        'img' => '/images/student-life/ebsb/gallery-09.jpg',
                    ],
                ],
                'cName' => 'Dr. Archana Ekbote',
                'cDept' => 'Information Technology',
                'cMail' => 'archana.ekbote@vcet.edu.in',
                'staff' => [
                    [
                        'role' => 'Member',
                        'name' => 'Mr. Vikrant Agaskar',
                        'dept' => 'Computer Engineering',
                    ],
                    [
                        'role' => 'Member',
                        'name' => 'Ms. Shraddha Gosavi',
                        'dept' => 'First Year Engineering',
                    ],
                    [
                        'role' => 'Member',
                        'name' => 'Ms. Anagha Singh',
                        'dept' => 'Mechanical Engineering',
                    ],
                    [
                        'role' => 'Member',
                        'name' => 'Ms. Aishwarya Anil',
                        'dept' => 'Civil Engineering',
                    ],
                    [
                        'role' => 'Member',
                        'name' => 'Ms. Odilia Gonsalves',
                        'dept' => 'Computer Sci & Engg (Data Science)',
                    ],
                    [
                        'role' => 'Member',
                        'name' => 'Ms. Sweety Patil',
                        'dept' => 'AIDS',
                    ],
                ],
                'studs' => [
                    [
                        'role' => 'President',
                        'name' => 'Rohit Sachin Redekar',
                        'dept' => 'Computer Engineering',
                    ],
                    [
                        'role' => 'Joint Secretary',
                        'name' => 'Dhruv Kadam',
                        'dept' => 'Mechanical Engineering',
                    ],
                    [
                        'role' => 'Member',
                        'name' => 'Prajakta Borse',
                        'dept' => 'Civil Engineering',
                    ],
                ],
            ],
            'ieee' => [
                'slug' => 'ieee',
                'metrics' => [
                    [
                        'lab' => 'Members',
                        'val' => '150+',
                    ],
                    [
                        'lab' => 'Events',
                        'val' => '20+',
                    ],
                    [
                        'lab' => 'Workshops',
                        'val' => '10+',
                    ],
                    [
                        'lab' => 'Achievements',
                        'val' => 'Top',
                    ],
                ],
                'highlights' => [
                    [
                        'val' => '150+',
                        'label' => 'Student Members',
                    ],
                    [
                        'val' => '20+',
                        'label' => 'Activities',
                    ],
                ],
                'events' => [
                    [
                        'title' => 'Anveshan',
                        'desc' => 'Anveshan is a product showcase event organized by IEEE VCET SB. This event provides an opportunity for students to learn about technological advancements of products used in industrial organizations. The event witnesses enthusiastic participation from companies which use this platform to display their latest innovations.',
                    ],
                    [
                        'title' => 'VNPS (VCET National Level Project Showcase)',
                        'desc' => 'VNPS is an event organized by VCET in association with various departments and student committees including IEEE, ISA, CSI, IETE, VMEA, ISHRAE and IGBC. The primary objective is to foster a research-oriented culture and promote experiential learning through project-based initiatives.',
                    ],
                    [
                        'title' => 'Oscillations',
                        'desc' => 'OSCILLATIONS is a technical paper presentation event annually organized by IEEE-SB and IETE-SF. The primary objective is to give due recognition to the inquisitiveness and creativity of students. It provides a platform for individuals to showcase their research skills and expertise.',
                    ],
                    [
                        'title' => 'Think Aloud',
                        'desc' => 'THINK ALOUD is an event organized by VCET to promote academic excellence and enhance knowledge through engaging interdisciplinary discussions. It provides an inclusive platform for group discussions where students openly express thoughts in a formal setting.',
                    ],
                    [
                        'title' => 'Outreach Activity (STEM Workshop)',
                        'desc' => 'STEM workshop is a step towards providing a platform for students to use technology for learning science concepts, enhancing analytical and logical thinking skills. Fosters ingenuity, creativity, builds resilience, and encourages experiential learning.',
                    ],
                    [
                        'title' => 'Industrial Visit',
                        'desc' => 'Industrial Visits serve to broaden understanding of classroom concepts and real-world implementations. It facilitates networking with researchers and provides insights into future opportunities for research.',
                    ],
                    [
                        'title' => 'Seminars / Workshops / Hands-on Training',
                        'desc' => 'VCET organizes various hands-on technical workshops like MATLAB, Verilog, Arduino etc., useful for training and developing technical skills. We also organize seminars and training programs hosted by experienced industry experts.',
                    ],
                ],
                'cName' => 'IEEE Faculty Counselor',
                'cPos' => 'Faculty Counselor',
                'cMail' => 'vcet_inbox@vcet.edu.in',
                'cPhone' => '+91 0250-2338234',
                'team' => [
                    [
                        'pos' => 'Chairperson',
                        'cls' => 'BE',
                        'name' => 'Mr. Shikhar Mehta',
                    ],
                    [
                        'pos' => 'Vice Chairperson',
                        'cls' => 'TE',
                        'name' => 'Omkar Bhikle',
                    ],
                    [
                        'pos' => 'Secretary',
                        'cls' => 'BE',
                        'name' => 'Pinanshu Surve',
                    ],
                    [
                        'pos' => 'Deputy Secretary',
                        'cls' => 'TE',
                        'name' => 'Aditya Biradar',
                    ],
                    [
                        'pos' => 'Treasurer',
                        'cls' => 'BE',
                        'name' => 'Nilesh Jangid',
                    ],
                    [
                        'pos' => 'Deputy Treasurer',
                        'cls' => 'TE',
                        'name' => 'Yash Biranje',
                    ],
                    [
                        'pos' => 'Managing Head',
                        'cls' => 'BE',
                        'name' => 'Sarvesh Sant',
                    ],
                    [
                        'pos' => 'Deputy Managing Head',
                        'cls' => 'TE',
                        'name' => 'Dhruv Sharma',
                    ],
                    [
                        'pos' => 'Committee Coordinator',
                        'cls' => 'BE',
                        'name' => 'Achintya Nagar',
                    ],
                    [
                        'pos' => 'Deputy Committee Coordinator',
                        'cls' => 'TE',
                        'name' => 'Aaditya Bobade',
                    ],
                    [
                        'pos' => 'Technical Head',
                        'cls' => 'BE',
                        'name' => 'Saurabh Chavan',
                    ],
                    [
                        'pos' => 'Deputy Technical Head',
                        'cls' => 'TE',
                        'name' => 'Sahil Gorivale',
                    ],
                    [
                        'pos' => 'Technical Advisor',
                        'cls' => 'TE',
                        'name' => 'Sachin Chaudhary',
                    ],
                    [
                        'pos' => 'Publicity Head',
                        'cls' => 'BE',
                        'name' => 'Aditi Bhat',
                    ],
                    [
                        'pos' => 'Deputy Publicity Head',
                        'cls' => 'TE',
                        'name' => 'Hemant Jena',
                    ],
                    [
                        'pos' => 'Deputy Creative Head',
                        'cls' => 'TE',
                        'name' => 'Sanket Das',
                    ],
                ],
            ],
            'csi' => [
                'slug' => 'csi',
                'metrics' => [
                    [
                        'lab' => 'Members',
                        'val' => '120+',
                    ],
                    [
                        'lab' => 'Events',
                        'val' => '15+',
                    ],
                ],
                'highlights' => [
                    [
                        'val' => '120+',
                        'label' => 'Student Members',
                    ],
                ],
                'faculty' => [
                    [
                        'name' => 'Dr. Swati Varma',
                        'dept' => 'Computer Engineering',
                        'email' => 'swati.varma@vcet.edu.in',
                        'phone' => '9869775463',
                    ],
                    [
                        'name' => 'Ms. Maya Varghese',
                        'dept' => 'CSE-DS',
                        'email' => 'maya.varghese@vcet.edu.in',
                        'phone' => '9699547709',
                    ],
                    [
                        'name' => 'Ms. Pragati Patil',
                        'dept' => 'InfoTech',
                        'email' => 'pragati.patil@vcet.edu.in',
                        'phone' => '9769990253',
                    ],
                ],
                'team' => [
                    [
                        'pos' => 'Chairperson',
                        'name' => 'Siddharth Chakravarty',
                        'dept' => 'CSE(DS)',
                    ],
                    [
                        'pos' => 'Treasurer',
                        'name' => 'Aditya Bawane',
                        'dept' => 'IT',
                    ],
                    [
                        'pos' => 'Secretary',
                        'name' => 'Pranay Ippakayal',
                        'dept' => 'IT',
                    ],
                    [
                        'pos' => 'Secretary',
                        'name' => 'Sangini Shetty',
                        'dept' => 'IT',
                    ],
                    [
                        'pos' => 'Joint Secretary',
                        'name' => 'Vatsal Makadiya',
                        'dept' => 'COMPS',
                    ],
                    [
                        'pos' => 'Joint Secretary',
                        'name' => 'Sumit Mali',
                        'dept' => 'COMPS',
                    ],
                    [
                        'pos' => 'Technical Head',
                        'name' => 'Wajiha Kulsum',
                        'dept' => 'COMPS',
                    ],
                    [
                        'pos' => 'Technical Head',
                        'name' => 'Shubham Singh',
                        'dept' => 'IT',
                    ],
                    [
                        'pos' => 'Technical Head',
                        'name' => 'Parth Vasave',
                        'dept' => 'CSE(DS)',
                    ],
                    [
                        'pos' => 'Organizing Head',
                        'name' => 'Shreya Kathe',
                        'dept' => 'IT',
                    ],
                    [
                        'pos' => 'Organizing Head',
                        'name' => 'Kunal Patil',
                        'dept' => 'IT',
                    ],
                    [
                        'pos' => 'Organizing Head',
                        'name' => 'Aditi Gupta',
                        'dept' => 'IT',
                    ],
                    [
                        'pos' => 'Organizing Head',
                        'name' => 'Bhumi Kamble',
                        'dept' => 'IT',
                    ],
                    [
                        'pos' => 'Organizing Head',
                        'name' => 'Aditi Rasal',
                        'dept' => 'CSE(DS)',
                    ],
                    [
                        'pos' => 'PR Head',
                        'name' => 'Meenakshi Kshirsagar',
                        'dept' => 'IT',
                    ],
                    [
                        'pos' => 'PR Head',
                        'name' => 'Khushi Machhi',
                        'dept' => 'IT',
                    ],
                    [
                        'pos' => 'PR Head',
                        'name' => 'Shardul Brid',
                        'dept' => 'CSE(DS)',
                    ],
                    [
                        'pos' => 'Admin Head',
                        'name' => 'Gargi Betawadkar',
                        'dept' => 'COMPS',
                    ],
                    [
                        'pos' => 'Admin Head',
                        'name' => 'Shreya Dadhekar',
                        'dept' => 'CSE(DS)',
                    ],
                    [
                        'pos' => 'Admin Head',
                        'name' => 'Saivamshi Jilla',
                        'dept' => 'COMPS',
                    ],
                ],
            ],
            'iete' => [
                'slug' => 'iete',
                'metrics' => [
                    [
                        'lab' => 'Members',
                        'val' => '100+',
                    ],
                    [
                        'lab' => 'Events',
                        'val' => '12+',
                    ],
                ],
                'highlights' => [
                    [
                        'val' => '100+',
                        'label' => 'IETE Members',
                    ],
                ],
                'events' => [
                    [
                        'title' => 'Anveshan',
                        'desc' => 'Anveshan is a product showcase event which is organized by VCET IETE-SF in association with IEEE VCET SB. This event provides an opportunity to students to learn what are the advancements in technologies of products which are used in industrial organization.',
                    ],
                    [
                        'title' => 'Oscillations',
                        'desc' => 'Oscillations is a Technical Paper Presentation event by IETE Bombay section in which students from different colleges participate and present technical paper of their respective projects.',
                    ],
                    [
                        'title' => 'Technical Workshops',
                        'desc' => 'VCET IETE-SF organizes various technical workshops for students like MATLAB, Verilog, Arduino etc. which are useful for developing technical skills.',
                    ],
                    [
                        'title' => 'Industry Oriented Training',
                        'desc' => 'VCET IETE-SF organises various industry oriented training programmes like Embedded C and ARM processor, Python, etc. which provides technical exposure to the students.',
                    ],
                    [
                        'title' => 'VNPS (VCET National Level Project Showcase)',
                        'desc' => 'VNPS is a project showcase event of VCET which is organized by all the student chapters of VCET. It provides a platform for students of VCET and from other colleges to showcase their skills.',
                    ],
                ],
                'cName' => 'IETE Faculty In-charge',
                'cPos' => 'Faculty In-charge',
                'cMail' => 'vcet_inbox@vcet.edu.in',
                'cPhone' => '+91 0250-2338234',
                'teamFinal' => [
                    [
                        'pos' => 'CHAIRMAN',
                        'name' => 'ADITYA NAIK',
                    ],
                    [
                        'pos' => 'SECRETARY',
                        'name' => 'YASH LAL',
                    ],
                    [
                        'pos' => 'COMMITTEE COORDINATOR',
                        'name' => 'KHUSHBOO PATEL',
                    ],
                    [
                        'pos' => 'TREASURER',
                        'name' => 'VIRAJ JADHAV',
                    ],
                    [
                        'pos' => 'EVENT COORDINATOR',
                        'name' => 'SHRISHTI SHETTY',
                    ],
                    [
                        'pos' => 'TECHNICAL ADVISOR',
                        'name' => 'DIVYA TATKARE',
                    ],
                    [
                        'pos' => 'DESIGNER HEAD',
                        'name' => 'PARTH DHURI',
                    ],
                    [
                        'pos' => 'PRO INCHARGE',
                        'name' => 'JANHVI MEHTA',
                    ],
                    [
                        'pos' => 'Magazine Head',
                        'name' => 'Pranita Kapse',
                    ],
                    [
                        'pos' => 'PRO Head',
                        'name' => 'Shrija Shetty',
                    ],
                    [
                        'pos' => 'CREATIVE HEAD',
                        'name' => 'YOGENDRA MARATHE',
                    ],
                ],
                'teamThird' => [
                    [
                        'pos' => 'VICE-CHAIRPERSON',
                        'name' => 'OMKAR SAMANT',
                    ],
                    [
                        'pos' => 'DEPUTY SECRETARY',
                        'name' => 'ASHWINI RATHOD',
                    ],
                    [
                        'pos' => 'DEPUTY COMMITTEE COORDINATOR',
                        'name' => 'KETAKEE MODAK',
                    ],
                    [
                        'pos' => 'DEPUTY TREASURER',
                        'name' => 'SPREETI RANE',
                    ],
                    [
                        'pos' => 'DEPUTY EVENT COORDINATOR',
                        'name' => 'GAURAVI SHETTY',
                    ],
                    [
                        'pos' => 'DEPUTY TECHNICAL ADVISOR',
                        'name' => 'ALOK DUBEY',
                    ],
                    [
                        'pos' => 'DEPUTY PRO INCHARGE',
                        'name' => 'SAHIL PATIL',
                    ],
                    [
                        'pos' => 'DEPUTY TASK FORCE HEAD',
                        'name' => 'KARTHIK SHETTY, GARVIT GARG',
                    ],
                ],
            ],
            'ishrae' => [
                'slug' => 'ishrae',
                'metrics' => [
                    [
                        'lab' => 'Members',
                        'val' => '90+',
                    ],
                    [
                        'lab' => 'Events',
                        'val' => '10+',
                    ],
                ],
                'highlights' => [
                    [
                        'val' => '90+',
                        'label' => 'ISHRAE Members',
                    ],
                ],
                'events' => [
                    [
                        'title' => 'Jamboree',
                        'desc' => 'Jamboree is the flagship technical festival organized by ISHRAE-VCET Students Chapter. This vibrant event hosts various competitions including Technical Paper Presentation, T-Shirt Design, Mock Interview, Poster Design, Games, and seminars related to HVAC. The festival witnesses enthusiastic participation from students across various colleges.',
                    ],
                    [
                        'title' => 'ACREX & Quest Presentation',
                        'desc' => 'ACREX is a premier international exhibition on air conditioning, heating, ventilation, and allied engineering services. ISHRAE-VCET participates with presentations during ACREX and A Quest events, showcasing student research and innovations.',
                    ],
                    [
                        'title' => 'ISTL (ISHRAE Student Technical League)',
                        'desc' => 'ISTL is a prestigious competition where registered colleges participate to find the best air conditioning system design for IT/Commercial buildings. Teams perform heating load calculations and present 30-minute technical presentations before HVAC engineers. In ISTL 2018, VCET qualified among the top 5 teams.',
                    ],
                    [
                        'title' => 'Job Junction',
                        'desc' => 'Job Junction is an initiative by ISHRAE to provide job opportunities to fresh graduate engineers and help HVAC industries find qualified talent. Organized across India, this program bridges the gap between academic learning and industry requirements.',
                    ],
                    [
                        'title' => 'Industrial Visits',
                        'desc' => 'Regular industrial visits are organized to HVAC system related industries, allowing students to witness real-world implementations of classroom concepts. These visits facilitate networking with researchers and industry professionals.',
                    ],
                    [
                        'title' => 'Installation Ceremony',
                        'desc' => 'The annual Installation Ceremony marks the official installation of office bearers for the ISHRAE-VCET Students Chapter. This glorious event is blessed by the presence of eminent personalities from the HVAC industry and academia.',
                    ],
                ],
                'cName' => 'ISHRAE Faculty In-charge',
                'cPos' => 'Faculty In-charge',
                'cMail' => 'vcet_inbox@vcet.edu.in',
                'cPhone' => '+91 0250-2338234',
                'teamCoreYear' => '2025-26',
                'teamCore' => [
                    [
                        'pos' => 'President',
                        'cls' => 'BE',
                        'name' => 'Mr. Omkar Malusare',
                    ],
                    [
                        'pos' => 'Secretary',
                        'cls' => 'BE',
                        'name' => 'Mr. Dhruv Kadam',
                    ],
                    [
                        'pos' => 'Treasurer',
                        'cls' => 'BE',
                        'name' => 'Mr. Sachin Rai',
                    ],
                    [
                        'pos' => 'Technical Team Head',
                        'cls' => 'BE',
                        'name' => 'Mr. Omkar Bhoir',
                    ],
                    [
                        'pos' => 'PR Head',
                        'cls' => 'BE',
                        'name' => 'Harsh Dhembare',
                    ],
                    [
                        'pos' => 'Organizing Head',
                        'cls' => 'BE',
                        'name' => 'Mr. Rishabh Maurya',
                    ],
                ],
                'team2024Year' => '2024-25',
                'team2024' => [
                    [
                        'pos' => 'Member',
                        'cls' => 'TE',
                        'name' => 'Mr. Niharika Das',
                    ],
                    [
                        'pos' => 'Member',
                        'cls' => 'TE',
                        'name' => 'Mr. Nilesh Birje',
                    ],
                    [
                        'pos' => 'Member',
                        'cls' => 'TE',
                        'name' => 'Mr. Chandrashekha Mishra',
                    ],
                    [
                        'pos' => 'Member',
                        'cls' => 'TE',
                        'name' => 'Mr. Soham Karvir',
                    ],
                ],
                'team2021Year' => '2023-24',
                'team2021' => [
                    [
                        'pos' => 'Member TTH',
                        'cls' => 'SE',
                        'name' => 'Ms. Riya Rohidas Patil',
                    ],
                    [
                        'pos' => 'Member TTH',
                        'cls' => 'SE',
                        'name' => 'Mr. Shreya Narshim Pai',
                    ],
                    [
                        'pos' => 'Member RWH',
                        'cls' => 'SE',
                        'name' => 'Mr. Varad Santosh Takke',
                    ],
                    [
                        'pos' => 'Member PH',
                        'cls' => 'SE',
                        'name' => 'Mr. Suyash Mahesh Hoskote',
                    ],
                    [
                        'pos' => 'Member',
                        'cls' => 'SE',
                        'name' => 'Mr. Jitesh Yeshwant Bhagudia',
                    ],
                    [
                        'pos' => 'Member',
                        'cls' => 'SE',
                        'name' => 'Mr. Aditya Dnyaneshwar Patane',
                    ],
                    [
                        'pos' => 'Member',
                        'cls' => 'SE',
                        'name' => 'Mr. Prasant Simanchal Sahu',
                    ],
                    [
                        'pos' => 'Member',
                        'cls' => 'SE',
                        'name' => 'Mr. Tejash Umesh Surti',
                    ],
                    [
                        'pos' => 'Member',
                        'cls' => 'SE',
                        'name' => 'Ms. Vaibhavi Deepak Murkar',
                    ],
                    [
                        'pos' => 'Member',
                        'cls' => 'SE',
                        'name' => 'Mr. Rahul Sunil Patil',
                    ],
                    [
                        'pos' => 'Member',
                        'cls' => 'SE',
                        'name' => 'Ms. Ashitha Ashok Poojari',
                    ],
                ],
            ],
            'vmea' => [
                'slug' => 'vmea',
                'metrics' => [
                    [
                        'lab' => 'Members',
                        'val' => '80+',
                    ],
                    [
                        'lab' => 'Events',
                        'val' => '8+',
                    ],
                ],
                'highlights' => [
                    [
                        'val' => '80+',
                        'label' => 'VMEA Members',
                    ],
                ],
                'events' => [
                    [
                        'title' => 'MECHEXPO',
                        'desc' => 'MECHEXPO is an industrial product showcase started by VMEA where our volunteers approach different industries to display their products in our showcase on Engineers Day. This event was a tribute to all engineers working for the technological progress of the nation. The products brought are presented and explained by the volunteers to all the students and professors.',
                    ],
                    [
                        'title' => 'Quizmania',
                        'desc' => 'Quizmania is a quiz competition for all the students of Mechanical Engineering. It is a portal where students get an opportunity to display their general as well as technical knowledge, challenging their intellect in every aspect. The brilliantly designed questions by the members of VMEA escalate overall understanding.',
                    ],
                    [
                        'title' => 'VNPS',
                        'desc' => 'Vidyavardhini\'s National Level Project Showcase is the opportunity for students to showcase their ideas and designs through working models. These projects are carefully evaluated by judges chosen from the respective technical field. It is an event eagerly awaited by students and teachers alike.',
                    ],
                ],
                'cName' => 'VMEA Faculty In-charge',
                'cPos' => 'Faculty In-charge',
                'cMail' => 'vcet_inbox@vcet.edu.in',
                'cPhone' => '+91 0250-2338234',
                'team' => [
                    [
                        'pos' => 'President',
                        'name' => 'Tisha Paul (BE)',
                    ],
                    [
                        'pos' => 'Vice President',
                        'name' => 'Aftab Dafedar (TE)',
                    ],
                    [
                        'pos' => 'Secretary',
                        'name' => 'Suraj Patel (BE)',
                    ],
                    [
                        'pos' => 'Deputy Secretary',
                        'name' => 'Harsh Madhesiya (TE)',
                    ],
                    [
                        'pos' => 'Treasurer',
                        'name' => 'Abhigya Hazra (BE)',
                    ],
                    [
                        'pos' => 'Deputy Treasurer',
                        'name' => 'Abhishek Gharat (TE)',
                    ],
                    [
                        'pos' => 'Organizing Head',
                        'name' => 'Atharva Vartak (BE)',
                    ],
                    [
                        'pos' => 'Sponsorship Head',
                        'name' => 'Dipesh Bhatt (BE)',
                    ],
                    [
                        'pos' => 'Creative Head',
                        'name' => 'Mitali Salve (BE)',
                    ],
                    [
                        'pos' => 'Deputy Creative Head',
                        'name' => 'Paresh Patil (TE)',
                    ],
                    [
                        'pos' => 'Event Management Head',
                        'name' => 'Vivekkumar Gaud (BE)',
                    ],
                    [
                        'pos' => 'Publicity Head',
                        'name' => 'Dipesh Bhatt (BE)',
                    ],
                    [
                        'pos' => 'Deputy Publicity Head',
                        'name' => 'Ujjwal Upadhyay (TE)',
                    ],
                    [
                        'pos' => 'Technical Head',
                        'name' => 'Preet Mhatre (BE)',
                    ],
                ],
            ],
            'hackathon-events' => [
                'slug' => 'hackathon-events',
                'staff' => [
                    ['sr' => '1', 'name' => 'Dr. Thaksen Parvat (HOD)'],
                    ['sr' => '2', 'name' => 'Dr. Archana Ekbote (Coordinator)'],
                    ['sr' => '3', 'name' => 'Dr. Sainath Patil'],
                    ['sr' => '4', 'name' => 'Mr. Chandan Kolvankar'],
                    ['sr' => '5', 'name' => 'Dr. Madhavi Waghmare'],
                    ['sr' => '6', 'name' => 'Dr. Vaishali Shirsath'],
                    ['sr' => '7', 'name' => 'Dr. Anagha Patil'],
                    ['sr' => '8', 'name' => 'Ms. Pragati Patil'],
                    ['sr' => '9', 'name' => 'Ms. Snehal Mhatre'],
                    ['sr' => '10', 'name' => 'Mr. Nitin Shingane'],
                    ['sr' => '11', 'name' => 'Mr. Amol Patil'],
                    ['sr' => '12', 'name' => 'Ms. Komal Shringarpure'],
                    ['sr' => '13', 'name' => 'Mr. Nilesh Patil'],
                    ['sr' => '14', 'name' => 'Mr. Kalpak Patil'],
                    ['sr' => '15', 'name' => 'Mr. Vinit Ambat'],
                ],
                'team' => [
                    ['pos' => 'Hackathon Head', 'names' => 'Siddhi Kolwankar'],
                    ['pos' => 'Joint Hackathon Head', 'names' => 'Shreya Parchurkar'],
                    ['pos' => 'Treasurer', 'names' => 'Vatsal Shah'],
                    ['pos' => 'Secretary', 'names' => 'Vinish Nagzarkar'],
                    ['pos' => 'Joint Secretary', 'names' => 'Pallavi Thakur'],
                    ['pos' => 'Organizing Head', 'names' => 'Harsh Sawant, Abhishek Hatuii, Shlok Shetty, Devyani Bhakare, Ruchi Gharat, Aditi Khambe, Mayank Mahajan'],
                    ['pos' => 'Technical Head', 'names' => 'Abhishek Jani, Himadri Manna, Aditya Trivedi, Pratyush Lokhande, Tanishka Wani'],
                    ['pos' => 'Web Consultant Head', 'names' => 'Pradip Pall, Rishabh Naharl, Raj Srivastav'],
                    ['pos' => 'Sponsorship Head', 'names' => 'Harsh Churi, Rakesh Zore'],
                    ['pos' => 'PR and Publicity Head', 'names' => 'Tanmay Arsania, Anish Mohite, Aashlesha Rajput, Vedant Lad'],
                ],
                'metrics' => [
                    ['val' => '30hrs', 'lab' => 'Non-Stop Coding'],
                    ['val' => '100+', 'lab' => 'Participating Teams'],
                    ['val' => '50+', 'lab' => 'Projects Built'],
                    ['val' => '20+', 'lab' => 'Industry Experts'],
                ],
                'gallery' => [
                    ['cap' => 'Hackathon Moment 1', 'img' => '/images/student-life/hackathon/gallery-01.jpg'],
                    ['cap' => 'Hackathon Moment 2', 'img' => '/images/student-life/hackathon/gallery-02.jpg'],
                    ['cap' => 'Hackathon Moment 3', 'img' => '/images/student-life/hackathon/gallery-03.jpg'],
                    ['cap' => 'Hackathon Moment 4', 'img' => '/images/student-life/hackathon/gallery-04.jpg'],
                    ['cap' => 'Hackathon Moment 5', 'img' => '/images/student-life/hackathon/gallery-05.jpg'],
                    ['cap' => 'Hackathon Moment 6', 'img' => '/images/student-life/hackathon/gallery-06.jpg'],
                    ['cap' => 'Hackathon Moment 7', 'img' => '/images/student-life/hackathon/gallery-07.jpg'],
                    ['cap' => 'Hackathon Moment 8', 'img' => '/images/student-life/hackathon/gallery-08.jpg'],
                    ['cap' => 'Hackathon Moment 9', 'img' => '/images/student-life/hackathon/gallery-09.jpg'],
                    ['cap' => 'Hackathon Moment 10', 'img' => '/images/student-life/hackathon/gallery-10.jpg'],
                    ['cap' => 'Hackathon Moment 11', 'img' => '/images/student-life/hackathon/gallery-11.jpg'],
                    ['cap' => 'Hackathon Moment 12', 'img' => '/images/student-life/hackathon/gallery-12.jpg'],
                ],
            ],
            'nsdc' => [
                'slug' => 'nsdc',
                'metrics' => [
                    [
                        'lab' => 'Skill Programs',
                        'val' => '12+',
                    ],
                    [
                        'lab' => 'Participants',
                        'val' => '400+',
                    ],
                ],
            ],
            'igbc' => [
                'slug' => 'igbc',
                'metrics' => [
                    [
                        'lab' => 'Green Projects',
                        'val' => '10+',
                    ],
                    [
                        'lab' => 'Members',
                        'val' => '70+',
                    ],
                ],
                'highlights' => [
                    [
                        'val' => '10+',
                        'label' => 'Green Initiatives',
                    ],
                ],
                'events' => [
                    [
                        'title' => 'Activities',
                        'desc' => 'Student chapters often organize a variety of activities such as seminars, workshops, and guest lectures featuring professionals from the green building industry. These events aim to enhance the knowledge and skills of students in the field of sustainable construction.',
                    ],
                    [
                        'title' => 'Projects and Competitions',
                        'desc' => 'IGBC Student Chapters may initiate and participate in projects related to green building, sustainability, and environmental conservation. They may also organize or participate in competitions, hackathons, or design challenges to encourage innovative solutions.',
                    ],
                    [
                        'title' => 'Training and Skill Development',
                        'desc' => 'The student chapter may conduct training sessions or skill development programs to equip students with the necessary tools to incorporate green building principles into their future careers.',
                    ],
                    [
                        'title' => 'Networking Opportunities',
                        'desc' => 'Student chapters often provide a platform for networking among students, faculty, and professionals in the field. This can include industry visits, interaction with experts, and networking events.',
                    ],
                    [
                        'title' => 'Collaboration with Industry',
                        'desc' => 'Collaboration with local industry professionals, construction firms, and environmental organizations is common. This collaboration can provide students with insights into real-world projects and opportunities for internships.',
                    ],
                    [
                        'title' => 'Awareness Campaigns',
                        'desc' => 'Student chapters may engage in awareness campaigns within their academic community to promote the importance of sustainable building practices. This could involve organizing awareness drives, green building exhibitions, or community outreach programs.',
                    ],
                    [
                        'title' => 'Participation in IGBC Events',
                        'desc' => 'Student chapters may participate in or contribute to larger IGBC events, conferences, or initiatives. This allows students to connect with the broader green building community and stay updated on industry trends. The council also organizes Green Building Congress.',
                    ],
                ],
                'cName' => 'Dr. Viren Chandanshive',
                'cPos' => 'Faculty Incharge',
                'cMail' => 'viren.chandanshive@vcet.edu.in',
                'cPhone' => '9112196004',
                'cTitle' => 'Faculty Incharge',
                'cInitials' => 'VC',
                'team' => [
                    [
                        'pos' => 'President',
                        'cls' => 'BE',
                        'name' => 'Deeksha Shetty',
                        'dept' => 'Civil',
                    ],
                    [
                        'pos' => 'Secretary',
                        'cls' => 'BE',
                        'name' => 'Shreya Bari',
                        'dept' => 'Civil',
                    ],
                    [
                        'pos' => 'Treasurer',
                        'cls' => 'BE',
                        'name' => 'Aditya Kute',
                        'dept' => 'Civil',
                    ],
                    [
                        'pos' => 'Industry Institute Interaction Head',
                        'cls' => 'BE',
                        'name' => 'Prajakta Borse',
                        'dept' => 'Civil',
                    ],
                    [
                        'pos' => 'Creative Head',
                        'cls' => 'BE',
                        'name' => 'Kimaya Salunkhe',
                        'dept' => 'Civil',
                    ],
                    [
                        'pos' => 'Publicity and Magazine Head',
                        'cls' => 'BE',
                        'name' => 'Prerna Kasar',
                        'dept' => 'Civil',
                    ],
                    [
                        'pos' => 'Data Management Head',
                        'cls' => 'BE',
                        'name' => 'Saloni Pundpal',
                        'dept' => 'Civil',
                    ],
                    [
                        'pos' => 'Data Management Head',
                        'cls' => 'BE',
                        'name' => 'Rashi Pawaaskar',
                        'dept' => 'Civil',
                    ],
                ],
            ],
            'centurion' => [
                'slug' => 'centurion',
                'metrics' => [
                    ['val' => '120+', 'lab' => 'Team Members'],
                    ['val' => '5+', 'lab' => 'Built Vehicles'],
                    ['val' => '15+', 'lab' => 'National Events'],
                    ['val' => '6+', 'lab' => 'Years of Legacy'],
                ],
                'results' => [
                    ['team' => 'Team Centurions 1.0', 'event' => 'Quad Torc 2016', 'result' => '8th Overall Rank'],
                    ['team' => 'Team Centurions 2.0', 'event' => 'QBDC 2018', 'result' => '11th Rank Overall & 4th in Sales presentation'],
                    ['team' => 'Team Centurions 3.0', 'event' => 'QBDC 2020', 'result' => '13th Overall Rank'],
                    ['team' => 'Team Centurions 4.0', 'event' => 'Quad Torc 2021', 'result' => '5th Overall Rank'],
                    ['team' => 'Team Centurions 5.0', 'event' => 'Quad Torc 2022', 'result' => '8th Overall Rank'],
                    ['team' => 'Team Centurions 5.0', 'event' => 'Quad Torc 2023', 'result' => '9th Rank Overall, 4th in Business Plan Presentation'],
                ],
                'team' => [
                    ['name' => 'Omkar Hatkar', 'pos' => 'Team Captain', 'sub' => 'Chassis'],
                    ['name' => 'Akansha Kariya', 'pos' => 'Vice Captain', 'sub' => 'Management'],
                    ['name' => 'Omkar Gorule', 'pos' => 'Member', 'sub' => 'Vehicle Dynamics'],
                    ['name' => 'Rushabh Jadhav', 'pos' => 'Member', 'sub' => 'Power Transmission'],
                    ['name' => 'Heramb Shinde', 'pos' => 'Member', 'sub' => 'Braking'],
                    ['name' => 'Reuben Noronha', 'pos' => 'Member', 'sub' => 'Power Transmission'],
                    ['name' => 'Krupesh Bhoir', 'pos' => 'Member', 'sub' => 'Electrical'],
                    ['name' => 'Rohit Gorivale', 'pos' => 'Member', 'sub' => 'Steering'],
                    ['name' => 'Tanvi Kadam', 'pos' => 'Member', 'sub' => 'Management'],
                    ['name' => 'Dhruv Kotian', 'pos' => 'Member', 'sub' => 'Power Transmission'],
                    ['name' => 'Shravan Chaudhary', 'pos' => 'Member', 'sub' => 'Chassis'],
                    ['name' => 'Soorya Guddemane', 'pos' => 'Member', 'sub' => 'Social Media Handling'],
                    ['name' => 'Deep Patel', 'pos' => 'Member', 'sub' => 'Driver'],
                ],
                'fName' => 'Mr. Kamlesh Bachkar',
                'fDesig' => 'SAE Incharge',
                'fMail' => 'kamlesh.bachkar@vcet.edu.in',
                'fPhone' => '+919890852702',
                'fImg' => '/images/student-life/centurion/faculty/kamlesh-bachkar.jpg',
                'contacts' => [
                    ['name' => 'Mr. Kamlesh Bachkar', 'phone' => '+91 9890852702'],
                    ['name' => 'Mr. Omkar Hatkar', 'phone' => '+91 9764050936'],
                    ['name' => 'Akansha Kariya', 'phone' => '+91 7083975485'],
                ],
                'videos' => [
                    ['title' => 'Event Video 1', 'vid' => 'https://www.youtube.com/watch?v=e2y_zc2f0f0'],
                    ['title' => 'Event Video 2', 'vid' => 'https://youtu.be/OyoZsd6q03I'],
                    ['title' => 'Event Video 3', 'vid' => 'https://youtu.be/RU30hal-Qd4'],
                    ['title' => 'Event Video 4', 'vid' => 'https://youtu.be/cqC6kp8zFSQ'],
                    ['title' => 'Event Video 5', 'vid' => 'https://youtu.be/tS558BLiUoA'],
                    ['title' => 'Event Video 6', 'vid' => 'https://youtube.com/shorts/4PNuL8vCKg4?feature=share'],
                    ['title' => 'Event Video 7', 'vid' => 'https://youtu.be/TMx_l3n2pCI'],
                    ['title' => 'Event Video 8', 'vid' => 'https://youtu.be/SFL0HkwewZ0'],
                    ['title' => 'Event Video 9', 'vid' => 'https://youtu.be/jAEesFcw0F0'],
                ],
                'logos' => [
                    ['img' => '/images/student-life/centurion/sponsors/Ace.png'],
                    ['img' => '/images/student-life/centurion/sponsors/Dalmia.png'],
                    ['img' => '/images/student-life/centurion/sponsors/Galaxy_coating.png'],
                    ['img' => '/images/student-life/centurion/sponsors/HT.png'],
                    ['img' => '/images/student-life/centurion/sponsors/Kiran.png'],
                    ['img' => '/images/student-life/centurion/sponsors/mark.png'],
                    ['img' => '/images/student-life/centurion/sponsors/mbm_engineering.png'],
                    ['img' => '/images/student-life/centurion/sponsors/om_vir.png'],
                    ['img' => '/images/student-life/centurion/sponsors/Sigma_multitech.png'],
                    ['img' => '/images/student-life/centurion/sponsors/subAero.png'],
                    ['img' => '/images/student-life/centurion/sponsors/the_thermocol.png'],
                    ['img' => '/images/student-life/centurion/sponsors/turning_tech.png'],
                    ['img' => '/images/student-life/centurion/sponsors/union_bank.png'],
                ],
                'sponsorText' => 'Team Centurions is supported by sponsors and institutional support for design, manufacturing, and competition participation.',
                'email' => 'teamcenturionsvcet@gmail.com',
                'insta' => 'https://www.instagram.com/team_centurions',
                'facebook' => 'TeamCenturions',
            ],
            'airnova' => [
                'slug' => 'airnova',
                'metrics' => [
                    ['val' => '150+', 'lab' => 'Team Members'],
                    ['val' => '6+', 'lab' => 'Built Aircrafts'],
                    ['val' => '10+', 'lab' => 'National Events'],
                    ['val' => '5+', 'lab' => 'Years of Legacy'],
                ],
                'results' => [
                    ['event' => 'Aerodominator 7.0 (virtual) 2020', 'result' => '16th (AIR)', 'project' => 'Vaayuvaidya'],
                    ['event' => 'MSSA\'s Interplanetary Aerial Systems Challenge 2021 (virtual)', 'result' => 'Rank 21 Worldwide', 'project' => 'Dhairya'],
                    ['event' => 'Gesture Controlled drone project', 'result' => 'Research Project', 'project' => 'Coming soon'],
                ],
                'team' => [
                    ['name' => 'Rishabh Tripathi', 'contact' => '9369744734', 'pos' => 'Captain'],
                    ['name' => 'Prajjwal Vishwakarma', 'contact' => '8108269351', 'pos' => 'Vice - Captain'],
                    ['name' => 'Atharva Vaidya', 'contact' => '7507094765', 'pos' => 'Team Manager'],
                    ['name' => 'Kshitij Shetty', 'contact' => '9284294433', 'pos' => 'Head of Aerodynamics'],
                    ['name' => 'Umesh Mourya', 'contact' => '9021379849', 'pos' => 'Head of Structure'],
                    ['name' => 'Kunal Sharma', 'contact' => '8605902057', 'pos' => 'Head of Propulsion'],
                    ['name' => 'Gautham Kuckian', 'contact' => '8369483349', 'pos' => 'Head of R&D'],
                    ['name' => 'Ved Patil', 'contact' => '7776093444', 'pos' => 'Head of Documentation'],
                    ['name' => 'Pranay Gore', 'contact' => '9619220898', 'pos' => 'Head of Finance'],
                    ['name' => 'Raj Sutar', 'contact' => '9004720324', 'pos' => 'Head of Social Media'],
                    ['name' => 'Mitali Salve', 'contact' => '8425914589', 'pos' => 'Member of Aerodynamics'],
                    ['name' => 'Taher Barwaniwala', 'contact' => '8238544856', 'pos' => 'Member of Aerodynamics'],
                    ['name' => 'Anant Rai', 'contact' => '7400399737', 'pos' => 'Member of Aerodynamics'],
                    ['name' => 'Abhigya Hazra', 'contact' => '9604297830', 'pos' => 'Member of Aerodynamics'],
                    ['name' => 'Advait Tembvalkar', 'contact' => '9273152409', 'pos' => 'Member of Structure'],
                    ['name' => 'Ved Patil', 'contact' => '7776093444', 'pos' => 'Member of Structure'],
                    ['name' => 'Shreeyash Dadhekar', 'contact' => '9834825779', 'pos' => 'Member of Structure'],
                    ['name' => 'Ojas Sawant', 'contact' => '7304540939', 'pos' => 'Member of Structure'],
                    ['name' => 'Rahul Shah', 'contact' => '8554807653', 'pos' => 'Member of Propulsion'],
                    ['name' => 'Mihir Hakani', 'contact' => '7888250785', 'pos' => 'Member of Propulsion'],
                    ['name' => 'Vishal Sahani', 'contact' => '9819107789', 'pos' => 'Member of Propulsion'],
                    ['name' => 'Tushar Gawali', 'contact' => '7028610722', 'pos' => 'Member of Propulsion'],
                    ['name' => 'Onkar Suryavanshi', 'contact' => '9834791693', 'pos' => 'Member of Propulsion'],
                    ['name' => 'Hirenkumar Vyas', 'contact' => '7400142387', 'pos' => 'Member of R&D'],
                    ['name' => 'Pratham Ingawale', 'contact' => '8104339869', 'pos' => 'Member of R&D'],
                    ['name' => 'Harshkumar Devmurari', 'contact' => '8793702047', 'pos' => 'Member of R&D'],
                    ['name' => 'Kshitij Sonawane', 'contact' => '9766028021', 'pos' => 'Member of R&D'],
                    ['name' => 'Harshal Bhamare', 'contact' => '9970536201', 'pos' => 'Member of R&D'],
                    ['name' => 'Saurabh Rana', 'contact' => '9881614757', 'pos' => 'Member of R&D'],
                    ['name' => 'Mihir Gosavi', 'contact' => '8806675142', 'pos' => 'Member of R&D'],
                    ['name' => 'Pradip Pal', 'contact' => '8928998530', 'pos' => 'Member of R&D'],
                    ['name' => 'Prathamesh Thakare', 'contact' => '9665515996', 'pos' => 'Member of R&D'],
                    ['name' => 'Saurabh Shukla', 'contact' => '7021621470', 'pos' => 'Member of R&D'],
                    ['name' => 'Sanika Patil', 'contact' => '8806056269', 'pos' => 'Member of Finance & Marketing'],
                    ['name' => 'Richa Patel', 'contact' => '9372929636', 'pos' => 'Member of Finance & Marketing'],
                    ['name' => 'Nikita Mundaye', 'contact' => '9326450374', 'pos' => 'Member of Finance & Marketing'],
                    ['name' => 'Shreenand Pandere', 'contact' => '7977854715', 'pos' => 'Member of Finance & Marketing'],
                    ['name' => 'Pranay Gore', 'contact' => '9619220898', 'pos' => 'Member of Finance & Marketing'],
                    ['name' => 'Siddhesh Jalgaonkar', 'contact' => '9370322818', 'pos' => 'Member of Finance & Marketing'],
                    ['name' => 'Raj Sutar', 'contact' => '9004720324', 'pos' => 'Member of Finance & Marketing'],
                ],
                'fName' => 'Prof. Vishwas Palve',
                'fDesig' => 'Faculty In-Charge',
                'fMail' => '-Vishwas Palve @vcet.edu.in',
                'fPhone' => '+91 9870300102',
                'fImg' => '/images/student-life/airnova/faculty/vishwas-palve.jpg',
                'contacts' => [
                    ['name' => 'Prof. Vishwas Palve', 'phone' => '+91 9870300102'],
                    ['name' => 'Ayush Panchal', 'phone' => '+91 84229 89037'],
                    ['name' => 'Aditya Patane', 'phone' => '+91 88792 13394'],
                ],
                'sponsorText' => 'All of the events were financially managed by members of the team with support from our college providing reimbursements.',
                'email' => 'team.airnova.vcetofficial@gmail.com',
                'insta' => 'https://www.instagram.com/team_airnova/',
                'linkedin' => 'https://www.linkedin.com/company/team-airnova-1',
            ],
            'emechto' => [
                'slug' => 'emechto',
                'metrics' => [
                    ['val' => '50+', 'lab' => 'Team Members'],
                    ['val' => '2+', 'lab' => 'E-Bike Prototypes'],
                    ['val' => '2', 'lab' => 'Major Events'],
                    ['val' => '5+', 'lab' => 'Years of Legacy'],
                ],
                'results' => [
                    [
                        'title' => '2023-24 EMechto 2.0',
                        'desc' => 'Established in 2019, VCET EMECHTO participated in the LUMINOUS SIEP E-BIKE CHALLENGE 2024 organized by Imperial Society of Innovative Engineers (ISIEINDIA) at IES University Bhopal from January 24th to 28th.',
                        'result' => '15th Rank Overall | 1st Place : Business Plan & Cost | 3rd Place : Design',
                    ],
                    [
                        'title' => '2019-20 EMechto 1.0',
                        'desc' => 'The Asian E-Bike Challenge 2019 was held at Raghu Educational Institutions, Visakhapatnam on 25th to 29th September 2019. Team Emechto had secured an All India Rank of 12 in the championship.',
                        'result' => '12th Rank Overall (AIR)',
                    ],
                ],
                'sponsorText' => 'Team received sponsorship of Rs. 26,500 in the academic year 2023-24.',
                'sponsorAmount' => 'Rs. 26,500',
                'teamYear1' => '2023-24',
                'team1' => [
                    ['name' => 'Krish Vaity', 'branch' => 'Mechanical-BE', 'post' => 'Captain'],
                    ['name' => 'Naman Annadate', 'branch' => 'Mechanical-BE', 'post' => 'Vice – Captain'],
                    ['name' => 'Prashant Dubey', 'branch' => 'Mechanical-BE', 'post' => 'PT member'],
                    ['name' => 'Priyanshu Pawar', 'branch' => 'Mechanical-FE', 'post' => 'PT member'],
                    ['name' => 'Preeti Gupta', 'branch' => 'Mechanical-FE', 'post' => 'PT member'],
                    ['name' => 'Atharva Vaidya', 'branch' => 'Mechanical-BE', 'post' => 'Suspension member'],
                    ['name' => 'Ayush Shinde', 'branch' => 'Mechanical-FE', 'post' => 'Suspension member'],
                    ['name' => 'Maitreya Hole', 'branch' => 'Mechanical-SE', 'post' => 'Brakes member'],
                    ['name' => 'Vivekkumar Gaud', 'branch' => 'Mechanical-BE', 'post' => 'Brakes member'],
                    ['name' => 'Nilesh Pal', 'branch' => 'Mechanical-BE', 'post' => 'Brakes member'],
                    ['name' => 'Aditya Sahani', 'branch' => 'Mechanical-FE', 'post' => 'Brakes member'],
                    ['name' => 'Ronak Patel', 'branch' => 'Mechanical-BE', 'post' => 'Chassis member'],
                    ['name' => 'Sachin Pal', 'branch' => 'Mechanical-BE', 'post' => 'Chassis member'],
                    ['name' => 'Nikhil Solanke', 'branch' => 'Comps-FE', 'post' => 'Chassis member'],
                    ['name' => 'Sumit Metkari', 'branch' => 'Comps-FE', 'post' => 'PR member'],
                    ['name' => 'Bhavya Damani', 'branch' => 'AI&DS-FE', 'post' => 'PR member'],
                    ['name' => 'Hiren Vyas', 'branch' => 'AI&DS-BE', 'post' => 'Self-balancing member'],
                    ['name' => 'Yash Padhen', 'branch' => 'IT-FE', 'post' => 'Self-balancing member'],
                    ['name' => 'Tejas Wani', 'branch' => 'CSE/DS-BE', 'post' => 'Sponsorship member'],
                ],
                'teamYear2' => '2019-20',
                'team2' => [
                    ['name' => 'Mahendra Solanki', 'branch' => 'Mechanical', 'post' => 'Captain'],
                    ['name' => 'Harshal Joshi', 'branch' => 'Mechanical', 'post' => 'Vice – Captain'],
                    ['name' => 'Heramb Karpe', 'branch' => 'Mechanical', 'post' => 'Team member'],
                    ['name' => 'Omkar Devrukhkar', 'branch' => 'Mechanical', 'post' => 'Team member'],
                    ['name' => 'Nishant Bhilare', 'branch' => 'Mechanical', 'post' => 'Team member'],
                    ['name' => 'Suman Biswas', 'branch' => 'Mechanical', 'post' => 'Team member'],
                    ['name' => 'Navneet Prajapati', 'branch' => 'EXTC', 'post' => 'Team member'],
                    ['name' => 'Hiren Goti', 'branch' => 'EXTC', 'post' => 'Team member'],
                    ['name' => 'Swapnesh Karle', 'branch' => 'EXTC', 'post' => 'Team member'],
                ],
                'fName' => 'Mr. Rishabh Melwanki',
                'fDesig' => 'Faculty In-Charge',
                'fMail' => 'rishabh.melwanki@vcet.edu.in',
                'fPhone' => '+91 9029353539',
                'fImg' => '/images/student-life/emechto/faculty/rishabh-melwanki.jpg',
                'contacts' => [
                    ['name' => 'Mr. Rishabh Melwanki', 'phone' => '+91 9029353539'],
                    ['name' => 'Mr. Maitreya Hole', 'phone' => '+91 9028299869'],
                ],
                'email' => 'teamemechto@vcet.edu.in',
                'insta' => 'https://www.instagram.com/team_emechto/',
                'youtube' => 'https://www.youtube.com/@TEAMVCETEMECHTO',
            ],
            'external-projects' => [
                'slug' => 'external-projects',
                'ethanUrl' => '/ethan',
                'solecthonUrl' => '/solecthon',
            ],
            'career-at-vcet' => [
                'slug' => 'career-at-vcet',
                'recruitmentPdf' => '/pdfs/Studentlife@vcet/CareerAtVCET/Recruitment-Advertise-15-May-2025.pdf',
            ],
            'training' => [
                'slug' => 'training',
                'programs' => [
                    [
                        'icon' => 'Users',
                        'title' => 'Soft Skills Development',
                        'description' => 'Communication skills, presentation techniques, group discussions, team building, and leadership training to enhance professional competence.',
                    ],
                    [
                        'icon' => 'Monitor',
                        'title' => 'Aptitude Training',
                        'description' => 'Comprehensive aptitude training covering quantitative ability, logical reasoning, verbal ability, and data interpretation for placement readiness.',
                    ],
                    [
                        'icon' => 'Wrench',
                        'title' => 'Technical Workshops',
                        'description' => 'Hands-on technical workshops on emerging technologies, programming languages, tools, and frameworks relevant to industry requirements.',
                    ],
                    [
                        'icon' => 'Briefcase',
                        'title' => 'Mock Interviews',
                        'description' => 'Regular mock interview sessions with industry professionals to prepare students for actual placement interviews.',
                    ],
                    [
                        'icon' => 'BookOpen',
                        'title' => 'Resume Building',
                        'description' => 'Guidance on crafting effective resumes, cover letters, and LinkedIn profiles that stand out to recruiters.',
                    ],
                    [
                        'icon' => 'Target',
                        'title' => 'Industry Certifications',
                        'description' => 'Facilitating industry-recognized certifications from Google, AWS, Microsoft, Cisco, and other leading technology companies.',
                    ],
                ],
                'stats' => [
                    [
                        'icon' => 'Users',
                        'value' => '1000+',
                        'label' => 'Students Trained Annually',
                    ],
                    [
                        'icon' => 'Briefcase',
                        'value' => '50+',
                        'label' => 'Training Sessions',
                    ],
                    [
                        'icon' => 'Award',
                        'value' => '20+',
                        'label' => 'Industry Partners',
                    ],
                    [
                        'icon' => 'Lightbulb',
                        'value' => '15+',
                        'label' => 'Certification Programs',
                    ],
                ],
                'highlights' => [
                    'Year-round training calendar aligned with placement cycles',
                    'Dedicated training team with industry-experienced trainers',
                    'Training needs assessment based on industry trends and feedback',
                    'Personalized training tracks for different career aspirations',
                    'Assessment and feedback mechanism for continuous improvement',
                    'Bridge courses for students from diverse academic backgrounds',
                    'Online resources and practice platforms for self-paced learning',
                    'Guest sessions by industry leaders and successful alumni',
                ],
                'mainContent' => [
                    'Scheduling of pre-placement training programs in conjunction with academic schedule',
                    'Conducting Aptitude Development training sessions right from the third year of UG program',
                    'Collaborating with leading training agencies like IMS, Campus credential, Career Launcher for conduction of Aptitude Development training & Soft skills development to provide high-quality training by seasoned trainers experienced in corporate education.',
                    'Conducting technical and domain specific training sessions',
                    'Orientation of students on core companies opportunities and preparations required for placements.',
                    "Identification of students' soft skills and Aptitude development/training needs and provide additional sessions either through external/internal resources.",
                ],
                'events' => [
                    [
                        'name' => 'Aptitude Training',
                        'company' => 'Career Launcher (a part of CL Educate Ltd) focuses on diverse segments of learners across multiple age groups. Led by a team of highly qualified professionals, including IIT-IIM alumni, with a passion for excellence in education. Aptitude Training for students is arranged by Career Launcher team.',
                        'date' => 'Since 2019',
                        'image' => '/images/Trainging & Placement/Training/training-events1.png',
                    ],
                    [
                        'name' => 'AMCAT Test',
                        'company' => 'AMCAT (Aspiring Minds Computer Adaptive Assessment) is India\'s largest Employability Assessment and is recognized by over many companies. AMCAT gives candidates detailed feedback of their employability (seven stroke feedback) and helps connect them to over 40,000 entry level jobs every year. Duration of test - 03 hours.',
                        'date' => 'Since 2019',
                        'image' => '/images/Trainging & Placement/Training/training-events2.png',
                    ],
                    [
                        'name' => 'Aptitude Test Series',
                        'company' => 'CoCubes is India\'s leading assessment and hiring platform. They run assessments to measure employability across all domains - from programming to plumbing. CoCubes schedules regular aptitude exams and its assessments for our students allround the year.',
                        'date' => 'Since 2017',
                        'image' => '/images/Trainging & Placement/Training/training-events3.jpg',
                    ],
                    [
                        'name' => 'MaTPO Aptitude Idol-2019',
                        'company' => 'Maharashtra Association of TPOs (MaTPO) organized the Online Aptitude Test to improve Employability of students so that these students can get better employability exposure. MaTPO APTITUDE IDOL-2019 Round I was scheduled on 22nd July, 2019. Total 331 final year students from all branches of VCET participated in the round.',
                        'date' => '2019-20',
                        'image' => '/images/Trainging & Placement/Training/training-events4.png',
                    ],
                    [
                        'name' => 'Refresher Course on Technical interview Preparation.',
                        'company' => 'Refresher courses for enhancing basic programming skills and skills pertaining to the program are organized by the "Training & Placement Cell." These courses focus on reviewing and updating knowledge and skills required for clearing the aptitude. VCET Faculties conducts refreshers course for students of all the branches.',
                        'date' => 'Every Year',
                        'image' => '/images/Trainging & Placement/Training/training-events5.png',
                    ],
                    [
                        'name' => 'Aptitude Training by Campus Credentials',
                        'company' => 'Campus Credential is a training institute and has established itself as Forerunner in Competitive Exam training. Students in the Year 2017-18 & 2018-19 received aptitude training from this company.',
                        'date' => '2017 to 2019',
                        'image' => '/images/Trainging & Placement/Training/training-events6.png',
                    ],
                    [
                        'name' => 'Mock Interview',
                        'company' => 'Mock Interview sessions were organized at VCET for helping student getting hands on experience for facing the interviewers face to face and tackle difficult questions. Every year mock interviews are arranged in odd semesters to train students for interview process.',
                        'date' => 'Every Year',
                        'image' => '/images/Trainging & Placement/Training/training-events7.png',
                    ],
                    [
                        'name' => 'IMS',
                        'company' => 'IMS is a training institute for competitive exam training. Students in 2014-15 to 2016-17 received aptitude training.',
                        'date' => '2014 to 2017',
                        'image' => '/images/Trainging & Placement/Training/training-events8.png',
                    ],
                ],
                'careerHighlights' => [
                    'Seminars on Higher Studies',
                    'Talks on Career Guidance',
                    'Motivational lectures by Alumni, Entrepreneurs, Industry guests and Faculty.',
                    'Provision of books, magazines, periodicals on Competitive/Civil service/GATE/GRE/TOEFL etc. exams in the library',
                    'Subscription of newspapers related to career opportunities such as Rojgar Samachar',
                ],
                'careerGuidance' => [
                    [
                        'event' => 'Seminar on "Recruitment Process"',
                        'resourcePerson' => 'Mr. Swapnil Karvir - CEO, S S Dies Works. Experience of 10 Years in Product Management and Service Delivery across Banking, Telecom and Manufacturing. Experience - 15 Years.',
                        'image' => '/images/Trainging & Placement/Training/careerguidance-mrswapnilkarvir.jpg',
                    ],
                    [
                        'event' => 'Seminar on "Career in Finance Management"',
                        'resourcePerson' => 'Ms. Aishwarya Mohol - Treasury Deputy Manager in Forex at Axis Bank Mumbai. Experience - 10 Years.',
                        'image' => '/images/Trainging & Placement/Training/Aishwarya-Mohol.jpg',
                    ],
                    [
                        'event' => 'Seminar on AI and Machine Learning',
                        'resourcePerson' => 'Mr. Hemant Tendolkar - Oracle ERP (Oracle Financials) + Siebel CRM + MDM (UCM - Customer Master). Customer Experience: Social, Mobile, IoT and AI in CRM-CX, Voice Assistants (Alexa, Google) + Chatbots (FB, Twitter, Telegram etc.) for CRM-CX! Specialties: Technical / Integration Architect.',
                        'image' => '/images/Trainging & Placement/Training/careerguidanceHemant-Tendolkar.jpg',
                    ],
                    [
                        'event' => 'Seminar on Higher Education',
                        'resourcePerson' => 'Dr Ben Baliga. Treasury Deputy Manager in Forex at Axis Bank Mumbai. Experience - 22 Years.',
                        'image' => '/images/Trainging & Placement/Training/careerguidanceDr-Ben-Baliga.jpg',
                    ],
                    [
                        'event' => 'Seminar on Machine Learning',
                        'resourcePerson' => 'Mr. Gejo Sreenivasan - Director, Career Launcher, Mumbai. Experience - 20 Years in Education space. Specialties - Test-Prep - Up-Skilling - Product Management - All-things-Quant - eMarketing & SE',
                        'image' => '/images/Trainging & Placement/Training/careerguidanceGejo-Srineevasan.jpg',
                    ],
                    [
                        'event' => 'Seminar on higher studies',
                        'resourcePerson' => 'Mr. Bhupesh Daheria - EdTech Futurist | Educator | CEO, Aegis School of Data Science, Experience - 24 Years & managing trustee of Aegis Knowledge Trust',
                        'image' => '/images/Trainging & Placement/Training/Bhupesh-Daheria.jpg',
                    ],
                    [
                        'event' => 'Shaping Young Minds Programs',
                        'resourcePerson' => 'Tarapur Management Association',
                        'image' => '/images/Trainging & Placement/Training/careerguidanceTarapur-Mgmt-Association.jpg',
                    ],
                    [
                        'event' => 'Seminar on Career Guidance',
                        'resourcePerson' => 'Campus Credential',
                        'image' => '/images/Trainging & Placement/Training/careerguidanceCampusCredentials-logo.png',
                    ],
                ],
                'internshipDescription' => 'Gaining from course books, lectures and other investigation material doesn\'t get the job done for all encompassing learning. Down to earth and hands-on learning is fundamental for better comprehension of work forms. Industry internships are sorted out to uncover the students for industry condition which upgrades the down to earth comprehension of the ideas. The students are urged to take up internship programs during their semester break. Training and Placement cell give their guidelines, recommendations, scope and contact subtleties of industries. They additionally help the students by interacting with the industry persons, give them recommendation letters and other fundamental backings.',
                'internship' => [
                    ['step' => 'At first Training and Placement cell issue a letter for summer/winter internship for each student.'],
                    ['step' => 'Students submit this letter to individual organization/industry from where they need to seek training as an intern.'],
                    ['step' => 'After completion of training, industry gives a certificate or assessment letter.'],
                    ['step' => 'Students submit Xerox copy of their training certificate issued by industry to training and placement cell.'],
                    ['step' => 'Students submit feedback and training report for the completed internship.'],
                ],
                'internshipImage' => '/images/Trainging & Placement/Training/internship.png',
                'gallery' => [
                    ['image' => '/images/Trainging & Placement/Training/training-events1.png', 'title' => 'Training Activity 1'],
                    ['image' => '/images/Trainging & Placement/Training/training-events2.png', 'title' => 'Training Activity 2'],
                    ['image' => '/images/Trainging & Placement/Training/training-events3.jpg', 'title' => 'Training Activity 3'],
                    ['image' => '/images/Trainging & Placement/Training/training-events4.png', 'title' => 'Training Activity 4'],
                    ['image' => '/images/Trainging & Placement/Training/training-events5.png', 'title' => 'Training Activity 5'],
                    ['image' => '/images/Trainging & Placement/Training/training-events6.png', 'title' => 'Training Activity 6'],
                ],
            ],
            'e-cell' => [
                'slug' => 'e-cell',
                'about' => [
                    'The entrepreneurship cell of V.C.E.T., known as E-Cell is formed with an objective of fostering entrepreneurship skills amongst the students of V.C.E.T.',
                    'It is a student-driven and faculty-guided cell striving to channel the competencies of the budding engineers. It started in the year 2015 and now comprises an overwhelming strength of 50 students across various branches of V.C.E.T. Myriad of activities like seminars, talks & prototype building of the ideas are conducted for the students to strengthen their 6 Ps of success comprising of Patience, Persistence, Perspiration, Passion, Perseverance, and Pragmatism.',
                    'With a variety of programs E-Cell plays a key role in the development of entrepreneurial skills and giving an opportunity to the deserving. At the same time, it has been invoking a sense of responsibility towards the nation in students by empowering social start-up\'s as well.',
                ],
                'objectives' => [
                    'To inculcate entrepreneurial mindset amongst our students.',
                    'To help students validate their ideas.',
                    'To help students get mentors who can handhold them.',
                    'To help students to find business ecosystem and funding opportunity. Over the years we have tried to meet our motto by hosting various entrepreneurial events such as the Bizmaster competition, the Esummit and the Internship fair. We also hold various talk sessions with our students wherein speakers and entrepreneurs from various business backgrounds share their experiences and motivate the students to build a business mindset and help them to come forward with their ideas to kick start their entrepreneurial journey.',
                ],
                'ecellEvents' => [
                    [
                        'year' => '2022-2023',
                        'events' => [
                            [
                                'title' => 'Pitch Perfect',
                                'desc' => 'Elevate Your Startup Journey Through Pitch Perfect is a transformative event for aspiring entrepreneurs. Over two days, students immerse themselves in innovation, pitching creative business ideas to industry experts. With mentorship from seasoned professionals, they explore startup concepts and emerging trends, equipping them for success in the dynamic world of business.',
                                'speakers' => '',
                                'participants' => '',
                                'companies' => '',
                            ],
                            [
                                'title' => 'Startup Street',
                                'desc' => 'Discover Innovation at The Startup Street. Experience a showcase of entrepreneurial ingenuity at The Startup Street, where startups present their products and services to investors, industrialists, students, and customers. This exhibition offers a unique opportunity to network and engage directly with founders and co-founders, gaining insights into their journey and vision. With a diverse array of offerings spanning various fields, everyone can find something to learn from these innovative startups.',
                                'speakers' => '',
                                'participants' => '',
                                'companies' => '',
                            ],
                            [
                                'title' => 'Etalk',
                                'desc' => 'Past Event Recap: Emerging Technologies in Every Sector. This event provided invaluable insights from industry experts on their journey to building successful startups. Attendees had the opportunity to discover the pathways taken by professionals to cultivate thriving ventures. The event showcased the latest developments in technology across all domains, featuring speaker profiles including startup founders, ecosystem members, industry experts, entrepreneurs, finance institutions, government representatives, investors, and more. Stay tuned for future events!',
                                'speakers' => 'Mr. Abdul Basit Saboowala (Founder & CEO Holo Abdul, Holo Shiksha); Ms. Hetal Kudecha (Founder & Director Discidium Solutions); Ms. Richa Maheshwari (Founder-Evision Training); Ms. Radhika Bajoria (Founder-Radically Yours Inc USA, Building India\'s first prodcast with global women leaders - Wiping out the Norm); Mr. Soumyadeep Mukerjee (Building Spice Story, India\'s next Consumer Food SuperBrand); Mr. Pradipta Sahoo (CHRO; Board Member; Aligning Talent Capability, Change Mgt, Org Culture @ BFSI, ITES, Travel industries); Mr. Zubin Mehta (Top 300 Economic Times Young Leaders, CFA, Mentor & Financial Speaker, ICICI Prudential, Ex-Chegg Inc, Ex-Vedanta); Mr. Vishal Rupani (Building Sprect, Ex Co-founder, mCanvas / VP, Affinity, Advisor, TripperWifi, LinkedIn CAP 2022, 40 under 40, Teacher); Mr. Rammohan Bhave (CA 1980 CMA CS IFRS Faculty/advisor IFRS/Valuation/Strategy/Startup~Ind- Director~Alumna Reliance Mukesh Ambani, Foundsoft USA, Mittal London~President Asso of Valuation Prof, Limca record); Mr. Atul Juvle (Consulting Gen. Counsel, TEDx speaker & Independent Director)',
                                'participants' => '',
                                'companies' => '',
                            ],
                        ],
                    ],
                    [
                        'year' => '2021-2022',
                        'events' => [
                            [
                                'title' => 'Entrepreneur Desk',
                                'desc' => 'A platform for VCET\'s students & professionals to support, guide and promote their business and startups. Faculty provides proper guidance to the Entrepreneurs of VCET. This year 6 teams presented their startups, promoted it on this platform and shared the motivation, struggle, do\'s and don\'ts while starting their own startup.',
                                'speakers' => '',
                                'participants' => '',
                                'companies' => 'Coding Adda – Aditya Trivedi, SE-IT; Dice Bakes – Lavina Rathod, TE-COMPS; Cafe cineFX – Studios Sahil Patil, TE-IT; The Food Zest – Nidhi Mehta, TE-COMPS; Team Shavy Nutrition – Hritik Gavankar, BE-EXTC; Sharelelo – Kunal Patwa EXTC, Alumni, 2021 Graduate',
                            ],
                            [
                                'title' => 'Lights Camera Startup',
                                'desc' => 'The E-cell committee organized lights camera startup for VCET\'s students. In this session, students got to know about the various steps required in product development. Students got to learn that before developing any product research is needed in that field. The speaker gave us various insights and shared his great knowledge about Product development. He gave a glimpse of all the processes required to start a career in the product development industry. The webinar was an interactive one with lots of Q&A sessions from the audience. The webinar was a great success with splendid interactions. There were total 109 participants.',
                                'speakers' => 'Mr. Sikandar Manihar (Technical Director of FOX DOMOTICS PVT LTD.)',
                                'participants' => '109',
                                'companies' => '',
                            ],
                            [
                                'title' => 'Startup Genesis',
                                'desc' => 'Startup Genesis was a two-days long workshop program organized by Team E-CELL 2021-22 for young startups and entrepreneurs. Various experts with years of experience in their fields were invited to speak on a specific topic to guide young Entrepreneurs and Enthusiasts.',
                                'speakers' => 'Ideation: Mr. Arjun Panchal; Company Formation: Mr. Dipankar Verma; Product Development: Mr. Neil Sawant; Marketing: Mr. Brij Parekh; Finance: Mr. Charudatta Panda; Sales & Advertisement: Mr. Mohsin Sheikh; Compliances: Mr. Abhijit Barje; Government Schemes: Mr. Vishal Kumar; Competitors: Mr. Noorian Panjwani; Import/Export: Ms. Trupti Shah',
                                'participants' => '',
                                'companies' => '',
                            ],
                        ],
                    ],
                    [
                        'year' => '2020-2021',
                        'events' => [
                            [
                                'title' => 'Bizcharcha 20-21',
                                'desc' => 'Bizcharcha is an series of seminar, where in each episode we call various entrepreneurs from various fields to share their journey, help the students in understanding various aspects of Entrepreneurship. This year the number of registrations were 110.',
                                'speakers' => 'Mr. Rushi Shenghani (Founder of Earth Energy EV, Mumbai); Mr. Zubin Damania (Co-Founder at Social Media Bundle, Mumbai); Ms. Neha Agarwal (SEO Pioneer, Mompreneur)',
                                'participants' => '110',
                                'companies' => '',
                            ],
                            [
                                'title' => 'E-Summit 20-21',
                                'desc' => 'In this event various speakers and business personalities are invited for the event to mentor the youth, the ones who are aspiring to become entrepreneurs. The event is organized for exploring the startup ideas and the business nature to the students in the college and also to mentor the students regarding the trends in upcoming technology. This event takes place for two days.',
                                'speakers' => 'Ms. Ritu Malhotra; Mr. Rushikesh Pandit; Ms. Prachi Tehlan; Ms. Pallavi Mukherjee; Mr. Anand Prabhudesai; Mr. Praful Sharma; Mr. Anurag Khurana; Ms. Saumya Iyer',
                                'participants' => '',
                                'companies' => '',
                            ],
                            [
                                'title' => 'Internship Fair 20-21',
                                'desc' => 'It is a two-day program where various companies come to college and students get a chance to give an interview in their choice of company. The fair is held for students who require internships and helps them get a kick start to their careers. It helps students to inculcate skills that will be required in the corporate market. Held on 15th and 16th May 2021, with 13 companies and 119 student registrations.',
                                'speakers' => '',
                                'participants' => '119',
                                'companies' => 'Kraftpixel, Ryutek Technologies, Autocal, A-Dot Creation, Cerebro Spark, Abner Security, Navyuvak Enterprises, Booklustic, Fashion TV, Modern Innovative, Orena Solutions, Spicetech, Symphony Infotech',
                            ],
                            [
                                'title' => 'Bizmaster 20-21',
                                'desc' => 'It is a business plan competition, students from various fields of interest present their ideas, business models, strategies. This was the fifth year of Bizmaster organized by E-CELL. We had 12 teams participating from all over Mumbai. This year few participants got an opportunity for funding. The total prize money distributed was Rs. 40,000/-.',
                                'speakers' => 'Rushi Shenghani; Gaurav Mishra; Srijit Mondal',
                                'participants' => '12 teams',
                                'companies' => '',
                            ],
                        ],
                    ],
                    [
                        'year' => '2019-2020',
                        'events' => [
                            [
                                'title' => 'E-Summit',
                                'desc' => 'E-Summit is an annual flagship event effectuated with the intention to foster entrepreneurial initiatives. Spanning two days with speakers from Business, Marketing, Technology and Content Creation, it helps students get motivated towards the business aspect of life.',
                                'speakers' => 'Gaurav Mishra (Product Manager at Rebel Foods); Ravi Poddar (Executive Director, Kyndryl AWS Alliance leader); Anmol (Food Entrepreneur); Ankita Chawla (Influencer); Divya (Owns start-up, raised up to 2 lakhs)',
                                'participants' => '',
                                'companies' => '',
                            ],
                            [
                                'title' => 'Internship Fair 19-20',
                                'desc' => 'Conducted over a span of 2 days with a number of companies providing opportunities to students of all branches and with over 400+ registrations. The interviews were profusely conducted, providing students with an opportunity to gain experience of interviews and test their knowledge and skills for the industry.',
                                'speakers' => '',
                                'participants' => '400+',
                                'companies' => '',
                            ],
                        ],
                    ],
                    [
                        'year' => '2018-2019',
                        'events' => [
                            [
                                'title' => 'E-SUMMIT 19',
                                'desc' => 'E-Summit \'19 conducted by E-CELL committee under the guidance of Prof. Chandan Kolvankar was a successful event. Plenty of speakers from the business background spoke at length on entrepreneurial skills across the two-day event.',
                                'speakers' => 'Mr. Subhash Talekar; Mr. Sumer Singh; Mr. Gaurav Mishra; Mr. Varun Kodolikar; Mr. Abhishek Gharat; Ms. Neha Joshi & Ms. Gayatri Kale',
                                'participants' => '',
                                'companies' => '',
                            ],
                            [
                                'title' => 'BIZMASTER 19',
                                'desc' => 'This flagship business plan competition had 9 teams participating from all over Mumbai. Audiences witnessed a great battle among participants from the best colleges across the city. The winners were awarded cash prizes of Rs. 40,000, trophies, and certificates.',
                                'speakers' => '',
                                'participants' => '9 teams',
                                'companies' => '',
                            ],
                        ],
                    ],
                    [
                        'year' => '2017-2018',
                        'events' => [
                            [
                                'title' => 'Internship Fair 17-18',
                                'desc' => 'The team prepared the Internship Fair within a short period of time, approaching over fifty companies. Seven companies joined, conducting their interview processes within the college. There were 220 students who participated with 450 total form submissions. Participating companies included ImpactGuru, VPS Techub, RGM Technologies, Ebzaar, Seth Group Developers, Verdantis, and Tech Whizzers.',
                                'speakers' => '',
                                'participants' => '220',
                                'companies' => 'ImpactGuru, VPS Techub, RGM Technologies, Ebzaar, Seth Group Developers, Verdantis, Tech Whizzers',
                            ],
                            [
                                'title' => 'BIZMASTER 2018',
                                'desc' => 'The Bizmaster 2018 saw maximum participation by students. Members worked hard to flourish the event very well. This time few participants showed up with patents of their business product or idea. Judges included industry personages and one judge from Google. Prize pool was Rs. 40,000/-.',
                                'speakers' => '',
                                'participants' => '',
                                'companies' => '',
                            ],
                        ],
                    ],
                    [
                        'year' => '2016-2017',
                        'events' => [
                            [
                                'title' => 'ESUMMIT EVENT 2017',
                                'desc' => 'Organized to explore startup ideas and mentor youth aspiring to become entrepreneurs. Featured speakers included Mr. Mukesh Jain (CTO, VP Insights & Data at Capgemini India), Mr. Ishwar Jha (Founder & CEO at appetals), Mr. Devdatta Mainkar (CA), and Mr. Nishant Patel (founder Raw Engineering).',
                                'speakers' => 'Mr. Mukesh Jain; Mr. Ishwar Jha; Mr. Devdatta Mainkar; Mr. Nishant Patel',
                                'participants' => '',
                                'companies' => '',
                            ],
                            [
                                'title' => 'BIZMASTER 2017',
                                'desc' => 'The second year of Bizmaster received much more hype, with over 23 teams participating. With proper judging from business backgrounds and industry professionals (Mr. Mehul Khandedia & Mr. Swapnil Karvir), winning teams were awarded a prize worth Rs. 40,000/-.',
                                'speakers' => 'Mr. Mehul Khandedia; Mr. Swapnil Karvir',
                                'participants' => '23+ teams',
                                'companies' => '',
                            ],
                        ],
                    ],
                    [
                        'year' => '2015-2016',
                        'events' => [
                            [
                                'title' => 'BIZMASTER 2016',
                                'desc' => 'This is the year when the Entrepreneurship Cell was established. Bizmaster was launched as a competitive event where budding entrepreneurs come up with new startup ideas and convince judges from the industry of their viability. Top three winners were awarded prizes worth Rs. 40,000/-.',
                                'speakers' => '',
                                'participants' => '',
                                'companies' => '',
                            ],
                        ],
                    ],
                ],
                'inchargeName' => 'Mr. Vikrant Agaskar',
                'inchargeEmail' => 'vikrant.agaskar@vcet.edu.in',
                'inchargePhone' => '+91 9822836508',
                'members' => [
                    ['name' => 'Mr. Vikrant Agaskar'],
                    ['name' => 'Mrs. Mugdha Salvi'],
                    ['name' => 'Mrs. Shaista Khanam'],
                    ['name' => 'Mr. Viren Chandanshive'],
                    ['name' => 'Mr. Mukund Kavekar'],
                ],
                'gallery' => [
                    ['image' => '/images/Trainging & Placement/e-cell/gallery-1.jpg', 'title' => 'Image Placeholder 1'],
                    ['image' => '/images/Trainging & Placement/e-cell/gallery-2.jpg', 'title' => 'Image Placeholder 2'],
                    ['image' => '/images/Trainging & Placement/e-cell/gallery-3.jpg', 'title' => 'Image Placeholder 3'],
                    ['image' => '/images/Trainging & Placement/e-cell/gallery-4.jpg', 'title' => 'Image Placeholder 4'],
                    ['image' => '/images/Trainging & Placement/e-cell/gallery-5.jpg', 'title' => 'Image Placeholder 5'],
                    ['image' => '/images/Trainging & Placement/e-cell/gallery-6.jpg', 'title' => 'Image Placeholder 6'],
                ],
            ],
            'iiic' => [
                'slug' => 'iiic',
                'about' => [
                    'In today\'s world, Engineering Institutions need to interact with the corresponding Industries for improving the quality of the Engineers by understanding their expectations. VCET has started Industry Institute Interaction Cell with this objective to have more Companies involved and our students will get benefit from the MOU\'s done with these companies. We facilitate students for interacting with the Company by organizing events and activities. We want to help students to improve their knowledge and skills and for getting them job in good Companies. This III Cell tries to provide internship, Industrial visit, Guest Lectures & workshops for the students under MOU signed with the industries.',
                ],
                'objectives' => [
                    'To bridge the gap between Industry and Institute.',
                    'To establish convergence with industrial and research organizations from various fields through MOUs as a form of interaction.',
                    'To establish Centre of Excellence by industry/ corporate to provide real time exposure on technologies.',
                    'To share the experience and expertise between Institutions and Industry for mutual benefit.',
                ],
                'roles' => [
                    'To give industrial exposure to Faculty members and students, thus enabling them to tune their knowledge to cope with the industrial culture.',
                    'Continuing Education and Training for Faculty.',
                    'Training & Internship for Students.',
                    'B.E. Project work in industries under joint guidance of the faculty and experts from industry.',
                    'To assist the Departments in organizing workshops, conferences and symposia with joint participation of the industries.',
                    'Encouraging Engineers from industries to visit institution to deliver lectures.',
                    'To organize industrial visits for Faculty members and students.',
                    'To coordinate/ identify industrial partners for proposing \'Centre for Excellence\'.',
                    'To assist the Training and Placement Cell.',
                    'Visit of industry executives and practicing engineers to the institute for seeing research work and laboratories.',
                    'Memorandum of Understanding between the institute and industries to bring the two sides emotionally and strategically closer.',
                    'Visits of faculty to industry for study and discussions or delivering lectures on subjects of mutual interest.',
                    'Visiting faculty/professors from industries.',
                    'Practical training of students in industries.',
                ],
                'events' => [
                    [
                        'title' => 'Internship Program organized by IIIC, VCET and IETE',
                        'description' => 'Successfully completed Internship Program organized by IIIC, VCET and IETE, Mumbai centre. Students from VJTI, DBIT, Datta Meghe COE, Atharva COE, VIVA IT along with VCET participated.',
                        'image' => '/images/Trainging & Placement/iiic/iiic-event-1.jpg',
                    ],
                ],
            ],
            'placement' => [
                'slug' => 'placement',
                'reports' => [
                    [
                        'label' => 'Placement 2024-25',
                        'href' => '/pdfs/Training&Placements/Placement/PlacementStatistics/Placement-Summary-24-25-for-Website.pdf',
                        'year' => '2024-25',
                    ],
                    [
                        'label' => 'Placement 2023-24',
                        'href' => '/pdfs/Training&Placements/Placement/PlacementStatistics/Website-Data_merged-1(Placement2021-2022).pdf',
                        'year' => '2023-24',
                    ],
                    [
                        'label' => 'Placement 2022-23',
                        'href' => '/pdfs/Training&Placements/Placement/PlacementStatistics/Placement-2022-23.pdf',
                        'year' => '2022-23',
                    ],
                    [
                        'label' => 'Placement 2021-22',
                        'href' => '/pdfs/Training&Placements/Placement/PlacementStatistics/2021-22_Website(Placement).pdf',
                        'year' => '2021-22',
                    ],
                    [
                        'label' => 'Placement 2020-21',
                        'href' => '/pdfs/Training&Placements/Placement/PlacementStatistics/2020-21_Website(Placement).pdf',
                        'year' => '2020-21',
                    ],
                    [
                        'label' => 'Placement 2019-20',
                        'href' => '/pdfs/Training&Placements/Placement/PlacementStatistics/2019-20_Website(Placement).pdf',
                        'year' => '2019-20',
                    ],
                    [
                        'label' => 'Placement 2018-19',
                        'href' => '/pdfs/Training&Placements/Placement/PlacementStatistics/2018-19_Website(Placement).pdf',
                        'year' => '2018-19',
                    ],
                ],
                'objectives' => [
                    'To provide necessary support for implementing the mandate of providing excellent career opportunities for the students.',
                    'To plan and execute tasks like student skills development, soft skills training and career guidance.',
                    'To plan and implement campus interview process.',
                    'To equip students with necessary technical and behavioral competencies by rigorous and meticulously designed skills and aptitude practical trainings.',
                    'To provide all necessary facilities essential for the conduct of campus recruitment.',
                    'To formulate the strategy for roll-out of campus recruitment and placement policy for the campus eligible students.',
                    'To develop and sustain a long term mutually beneficial relationship with the industry.',
                ],
                'placementCell' => [
                    'members' => [
                        [
                            'name' => 'Mr. Prafulla Patil',
                            'role' => 'Placement Manager',
                            'image' => '/images/Trainging & Placement/Placement/training-placementcell-prafulla.jpg',
                            'email' => 'placements@vcet.edu.in',
                            'mobile' => '7710070966',
                            'phone' => '0250-2338234 (Extn:228)',
                        ],
                        [
                            'name' => 'Mr. Sanket Patil',
                            'role' => 'Training And Placement Officer',
                            'image' => '/images/Trainging & Placement/Placement/training-placementcell-sanketpatil.jpg',
                            'email' => 'placements@vcet.edu.in',
                            'mobile' => '7710070970 / 9987173606',
                            'phone' => '0250-2338234 (Extn:228)',
                        ],
                    ],
                    'committeePdf' => '/pdfs/Training&Placements/Placement/PlacementCell/Training-and-Placement-Committee_1-2.pdf',
                ],
                'gallery' => [
                    ['image' => '/images/Trainging & Placement/Placement/placement-gallery-1.jpg', 'title' => 'Placement Activity 1'],
                    ['image' => '/images/Trainging & Placement/Placement/placement-gallery-2.jpg', 'title' => 'Placement Activity 2'],
                    ['image' => '/images/Trainging & Placement/Placement/placement-gallery-3.jpg', 'title' => 'Placement Activity 3'],
                    ['image' => '/images/Trainging & Placement/Placement/placement-gallery-4.jpg', 'title' => 'Placement Activity 4'],
                    ['image' => '/images/Trainging & Placement/Placement/placement-gallery-5.jpg', 'title' => 'Placement Activity 5'],
                    ['image' => '/images/Trainging & Placement/Placement/placement-gallery-6.jpg', 'title' => 'Placement Activity 6'],
                ],
                'statistics' => [
                    [
                        'title' => 'Higher Studies',
                        'yAxisLabel' => 'No. of students admitted to higher studies',
                        'maxValue' => 50,
                        'values' => [
                            ['year' => '2018-19', 'value' => 34, 'color' => 'bg-[#1a4b7c]'],
                            ['year' => '2019-20', 'value' => 36, 'color' => 'bg-[#2f6298]'],
                            ['year' => '2020-21', 'value' => 49, 'color' => 'bg-[#3a6fa8]'],
                            ['year' => '2021-22', 'value' => 41, 'color' => 'bg-[#fdb813]'],
                            ['year' => '2022-23', 'value' => 21, 'color' => 'bg-[#d89c0f]'],
                            ['year' => '2023-24', 'value' => 26, 'color' => 'bg-[#214e7f]'],
                        ],
                    ],
                    [
                        'title' => 'Highest Package',
                        'yAxisLabel' => 'Package (LPA)',
                        'maxValue' => 25,
                        'unit' => 'LPA',
                        'values' => [
                            ['year' => '2018-19', 'value' => 21, 'color' => 'bg-[#1a4b7c]'],
                            ['year' => '2019-20', 'value' => 7, 'color' => 'bg-[#2f6298]'],
                            ['year' => '2020-21', 'value' => 9, 'color' => 'bg-[#3a6fa8]'],
                            ['year' => '2021-22', 'value' => 18, 'color' => 'bg-[#fdb813]'],
                            ['year' => '2022-23', 'value' => 11, 'color' => 'bg-[#d89c0f]'],
                            ['year' => '2023-24', 'value' => 10, 'color' => 'bg-[#214e7f]'],
                        ],
                    ],
                ],
                'recruiters' => [
                    'bannerImage' => '/images/Trainging & Placement/Placement/placements-recruiters.jpg',
                ],
            ],
        ];

        foreach ($sections as $key => $data) {
            $sections[$key]['updatedAt'] = $now;
        }

        return $sections;
    }
}
