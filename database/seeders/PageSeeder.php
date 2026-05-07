<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Page;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |------------------------------------------------------------------
        | HOME
        |------------------------------------------------------------------
        */
        Page::updateOrCreate(['slug' => 'home'], [
            'title'     => 'Home',
            'type'      => 'dynamic',
            'template'  => 'home',
            'is_active' => true,
            'content'   => null,
            'data'      => [
                'hero' => [
                    'subtitle'    => 'FlexAir: High-Pressure Dual-Stage Air Washing & Active Filtration System',
                    'title'       => "We don't just filter air — we wash it, separate it, purify it and return it clean.",
                    'description' => 'FlexAir is a dual-stage air washing system that captures and cleans polluted indoor air using water-washing, high-pressure separation, and active filtration. Designed for hospitals, clinics, care homes, and sensitive indoor environments. Our product:',
                    'btn1_text'   => 'How It Works',
                    'btn1_url'    => '#features',
                    'btn2_text'   => 'Contact Us',
                    'btn2_url'    => '#contact',
                    'bullets'     => [
                        'Will reduce airborne infection risk',
                        'Provide dual-stage purification (water + filtration)',
                        'Is a portable, plug-and-operate device',
                    ],
                ],
                'features_section' => [
                    'heading' => 'Why FlexAir?',
                    'subtext' => 'Sanitising air where it is needed most, FlexAir exists to create cleaner and safer indoor spaces. Our mission is to bring hospital-grade purification to your everyday environment.',
                    'bullets' => [
                        ['title' => 'Hospital-Grade Purification', 'text' => 'Professional tech brought to homes, workplaces, and public buildings.'],
                        ['title' => 'Human Health First',          'text' => 'Systems designed specifically to protect health and support clean breathing.'],
                        ['title' => 'Reliable & Affordable',       'text' => 'High-end engineering made accessible for every environment.'],
                        ['title' => 'Risk Reduction',              'text' => 'Effective engineering to significantly help reduce airborne contamination.'],
                    ],
                ],
                'about_section' => [
                    'heading' => 'Who We Are',
                    'text'    => 'FlexAir is a portable device about a meter tall designed to clean the air of indoor environments. It uses High-Pressure Dual-Stage Air Washing & an Active Filtration System to remove debris and other small particles from the air—something standard ventilation systems do not.',
                    'image'   => 'src/media/who-we-are.jpg',
                ],
            ],
        ]);

        /*
        |------------------------------------------------------------------
        | ABOUT
        |------------------------------------------------------------------
        */
        Page::updateOrCreate(['slug' => 'about'], [
            'title'     => 'About Us',
            'type'      => 'dynamic',
            'template'  => 'about',
            'is_active' => true,
            'content'   => null,
            'data'      => [
                'hero' => [
                    'heading' => 'What is FlexAir',
                    'text'    => 'FlexAir is a portable device about a meter tall designed to clean the air of indoor environments. It uses High-Pressure Dual-Stage Air Washing & an Active Filtration System to remove debris and other small particles from the air something standard ventilation systems do not.',
                    'image'   => 'src/media/who-we-are.jpg',
                ],
                'mission' => [
                    'heading' => 'Our mission',
                    'quote'   => 'To improve indoor air quality for every environment by designing professional, reliable and affordable air purification systems that protect human health, support clean breathing, and help reduce airborne contamination.',
                    'text'    => 'FlexAir exists to create cleaner and safer indoor spaces. Our goal is to bring hospital-grade purification to everyday locations using simple and effective engineering that everyone can use.',
                    'targets' => ['homes', 'workplaces', 'care homes', 'public buildings'],
                ],
                'team' => [
                    'heading' => 'Our team',
                    'subtext' => 'We have a small team of professional qualified engineers, chemists and designers working to make FlexAir the best product it can be.',
                    'member'  => [
                        'name'  => 'Yılmaz Tatar',
                        'title' => 'Founder & Product Developer',
                        'bio'   => 'Background in Engineering-focused product development, air purification systems, applied R&D and prototyping.',
                        'photo' => 'src/media/yilmaz-pic.jpeg',
                    ],
                ],
            ],
        ]);

        /*
        |------------------------------------------------------------------
        | FEATURES
        |------------------------------------------------------------------
        */
        Page::updateOrCreate(['slug' => 'features'], [
            'title'     => 'Features',
            'type'      => 'dynamic',
            'template'  => 'features',
            'is_active' => true,
            'content'   => null,
            'data'      => [
                'hero' => [
                    'title'       => 'Clean Air Is No Longer a Dream. It\'s a Standard.',
                    'subtitle'    => 'FlexAir removes what current systems leave behind.',
                    'description' => 'FlexAir is a professional air purification device that combines water-based air washing, high-pressure aerosol removal, and active filtration inside a dual-chamber pressurized body.',
                    'bullets'     => [
                        'High Pressure Dual-Stage Air Washing & Active Filtration System',
                        'Is a Professional-Grade Environmental Health Device.',
                        'Made for: Hospitals, Care Homes, Gyms, Offices, Homes, Commercial Sites',
                    ],
                ],
                'process_steps' => [
                    ['step' => 1, 'title' => 'Air Intake',               'text' => 'High-pressure fan pulls contaminated air inside the first chamber.'],
                    ['step' => 2, 'title' => 'Water Washing Chamber',    'text' => 'A 360° spray ring washes the air; heavy particles, dust, smoke and aerosols drop into the water.'],
                    ['step' => 3, 'title' => 'Dual-Stage Separation',    'text' => 'Separated water and particle mixture falls into the base tank. Cleaned air rises to second chamber.'],
                    ['step' => 4, 'title' => 'Active Filtration Stage',  'text' => 'The air passes through replaceable carbon + fiber filters to remove odours, chemicals, TVOC, etc.'],
                    ['step' => 5, 'title' => 'Final Air Output',         'text' => 'Treated and refreshed air is pushed back to the room with balanced pressure and reduced noise.'],
                    ['step' => 6, 'title' => 'Sensor & Monitoring Unit', 'text' => 'PM2.5, TVOC, humidity, and temperature sensors update and are displayed digitally.'],
                ],
                'advantages' => [
                    'High-pressure dual washing system.',
                    'Strong performance for real environments.',
                    'High-Pressure Spray Nozzle Technology.',
                    'Replaceable filters and low running cost.',
                    'Modular design for mass production.',
                ],
            ],
        ]);

        /*
        |------------------------------------------------------------------
        | APPLICATIONS
        |------------------------------------------------------------------
        */
        Page::updateOrCreate(['slug' => 'applications'], [
            'title'     => 'Applications',
            'type'      => 'dynamic',
            'template'  => 'applications',
            'is_active' => true,
            'content'   => null,
            'data'      => [
                'hero' => [
                    'title' => 'FlexAir is more than just for home',
                    'text'  => 'We strive to improve indoor air quality for every environment by designing professional, reliable and affordable air purification systems that protect human health, support clean breathing, and help reduce airborne contamination.',
                ],
                'applications' => [
                    ['title' => 'Hospitals',           'text' => 'Designed for sensitive environments. Reduces airborne bacteria, viruses, odours, chemical traces, and improves patient & staff breathing safety.',             'image' => 'src/media/hospital.png'],
                    ['title' => 'Care homes',          'text' => 'Supports elderly breathing health by lowering dust, allergens, and airborne contaminants. Provides a cleaner, fresher and safer indoor atmosphere.',            'image' => 'src/media/carehouse.png'],
                    ['title' => 'Gyms & fitness centres', 'text' => 'Controls sweat odours, humidity particles, and dust from high foot traffic. Keeps training areas fresh during heavy usage hours.',                         'image' => 'src/media/gym.png'],
                    ['title' => 'Super markets',       'text' => 'Improves air quality around open food, storage and busy checkout areas. Reduces dust, odours, ventilation residue and aerosol particles.',                       'image' => 'src/media/supermarket.png'],
                    ['title' => 'Offices',             'text' => 'Cleaner shared workspace air = better comfort, focus and productivity. Reduces VOCs, dust and stale ventilation air.',                                          'image' => 'src/media/office.png'],
                    ['title' => 'Schools',             'text' => 'Supports student & teacher well-being. Manages germs, chalk dust, odours and crowded room air contamination.',                                                  'image' => 'src/media/school.jpg'],
                    ['title' => 'Homes',               'text' => 'Ideal for families, allergy sufferers and pet owners. Reduces dust, humidity particles, cooking odours and improves daily indoor breathing quality.',           'image' => 'src/media/home.jpg'],
                ],
            ],
        ]);

        /*
        |------------------------------------------------------------------
        | CONTACT
        |------------------------------------------------------------------
        */
        Page::updateOrCreate(['slug' => 'contact'], [
            'title'     => 'Contact',
            'type'      => 'static',
            'template'  => 'contact',
            'is_active' => true,
            'content'   => null,
            'data'      => [
                'hero' => [
                    'title' => 'Get in Touch',
                    'text'  => 'Have questions about FlexAir technology or need a custom solution for your facility? Our team of experts is ready to help you breathe cleaner air.',
                ],
                'contact' => [
                    'address'   => 'WH208, Weatherill House, New South Quarter, Croydon, CR0 4WF. United Kingdom',
                    'phone'     => '+44 7754 796300',
                    'email'     => 'info@flexairtechnologies.co.uk',
                    'map_embed' => 'https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d768.5784538601821!2d-0.11677178098067201!3d51.37395596202237!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1sWH208%2C%20Weatherill%20House%2C%20New%20South%20Quarter%2C%20Croydon%2C%20CR0%204WF.%20United%20Kingdom!5e1!3m2!1str!2str!4v1775989889746!5m2!1str!2str',
                ],
            ],
        ]);

        $this->command->info('✅ 5 sayfa başarıyla oluşturuldu: home, about, features, applications, contact');
    }
}