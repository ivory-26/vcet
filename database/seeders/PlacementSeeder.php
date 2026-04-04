<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlacementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $data = [
            ['company' => 'Accenture', 'logo' => '/images/recruiters_clean/Accenture-Logo-PNG-Vector-EPS-Free-Download.jpeg'],
            ['company' => 'Arcon', 'logo' => '/images/recruiters_clean/arcon-logo.png'],
            ['company' => 'Bristlecone', 'logo' => '/images/recruiters_clean/bristlecone-logo.png'],
            ['company' => 'BuiltIO', 'logo' => '/images/recruiters_clean/builtio-300x72-1.png'],
            ['company' => 'Capgemini', 'logo' => '/images/recruiters_clean/Capgemini-300x67-1.png'],
            ['company' => 'Coca-Cola', 'logo' => '/images/recruiters_clean/coca-300x99-1.png'],
            ['company' => 'Cognizant', 'logo' => '/images/recruiters_clean/cognizant-logo.png'],
            ['company' => 'Godrej Infotech', 'logo' => '/images/recruiters_clean/godrej-infotech.jpeg'],
            ['company' => 'Hexaware', 'logo' => '/images/recruiters_clean/hexaware-logo.jpeg'],
            ['company' => 'IBM', 'logo' => '/images/recruiters_clean/IBM-logo.png'],
            ['company' => 'Infosys', 'logo' => '/images/recruiters_clean/infosys-300x116-1.png'],
            ['company' => 'Interactive Brokers', 'logo' => '/images/recruiters_clean/interactive-brokers.jpeg'],
            ['company' => 'Johnson Controls', 'logo' => '/images/recruiters_clean/Johnson-logo.png'],
            ['company' => 'L&T', 'logo' => '/images/recruiters_clean/lt-300x81-1.jpg'],
            ['company' => 'LTIMindtree', 'logo' => '/images/recruiters_clean/lti-logo.png'],
            ['company' => 'Mahindra', 'logo' => '/images/recruiters_clean/mahindra-300x85-1.png'],
            ['company' => 'Neebal Technologies', 'logo' => '/images/recruiters_clean/neebal-technologoes.jpeg'],
            ['company' => 'Persistent Systems', 'logo' => '/images/recruiters_clean/logo-rgb-black-e1751968833241.png'],
            ['company' => 'Schneider Electric', 'logo' => '/images/recruiters_clean/schneider-logo.png'],
            ['company' => 'Tata Power', 'logo' => '/images/recruiters_clean/Tata-Power.png'],
            ['company' => 'Technimant', 'logo' => '/images/recruiters_clean/Technimant-logo.png'],
            ['company' => 'Verdantis', 'logo' => '/images/recruiters_clean/verdantis-300x77-1.png'],
            ['company' => 'Vistaar', 'logo' => '/images/recruiters_clean/Vistaar-logo-1.png'],
            ['company' => 'Vodafone', 'logo' => '/images/recruiters_clean/VODAPHONE.jpg'],
            ['company' => 'Wipro', 'logo' => '/images/recruiters_clean/wipro-logo.png'],
            ['company' => 'Zensoft', 'logo' => '/images/recruiters_clean/Zensoft-logo.jpg'],
            ['company' => 'Zeus Learning', 'logo' => '/images/recruiters_clean/Zeus-Learning-logo.png']
        ];
        
        foreach($data as $item) {
            \App\Models\Placement::updateOrCreate(
                ['company' => $item['company']],
                [
                    'logo' => $item['logo'],
                    'year' => 2024,
                    'is_active' => true,
                    'package_lpa' => 0,
                    'student_count' => 0
                ]
            );
        }
    }
}
