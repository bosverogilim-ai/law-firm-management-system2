<?php

namespace Database\Seeders;

use App\Models\PageSection;
use Illuminate\Database\Seeder;

class HomeSectionSeeder extends Seeder
{
    public function run(): void
    {
        $sections = [
            [
                'section_key' => 'hero',
                'title' => 'Hero Slider',
                'subtitle' => null,
                'sort_order' => 1,
                'extra' => ['slides' => [
                    ['image' => 'assets/images/slider/slide-1.jpg', 'tag' => 'Family Law', 'title' => 'Our Independence Makes the Difference', 'text' => 'Nationally Established. Internationally Recognized', 'button_text' => 'Free Consultation', 'button_link' => '/consultation'],
                    ['image' => 'assets/images/slider/slide-2.jpg', 'tag' => 'Personal Injury', 'title' => 'Experienced Attorneys You Can Trust', 'text' => 'Dedicated to Protecting Your Rights', 'button_text' => 'Free Consultation', 'button_link' => '/consultation'],
                    ['image' => 'assets/images/slider/slide-3.jpg', 'tag' => 'Criminal Law', 'title' => 'Strong Defence, Proven Results', 'text' => 'Fighting for the Best Possible Outcome', 'button_text' => 'Free Consultation', 'button_link' => '/consultation'],
                    ['image' => 'assets/images/slider/slide-4.jpg', 'tag' => 'Business Law', 'title' => 'Trusted Legal Counsel for Business', 'text' => 'Guiding You Through Every Decision', 'button_text' => 'Free Consultation', 'button_link' => '/consultation'],
                ]],
            ],
            [
                'section_key' => 'about',
                'title' => 'We are the most popular law firm with various law services!',
                'subtitle' => 'About Valour Chambers',
                'body' => 'Maecenas tempus, tellus eget condimentum rhoncus, sem quam semper libero, sit amet adipiscing sem neque sed ipsum',
                'image' => 'assets/images/about.jpg',
                'button_text' => 'Read More About us',
                'button_link' => '/about',
                'sort_order' => 2,
                'extra' => [
                    'right_text' => 'Maecenas tempus, tellus eget condimentum rhoncus, sem quam semper libero, sit amet adipiscing sem neque sed ipsum. Nam quam nunc, blandit vel, luctus pulvinar, hendrerit id, lorem.',
                    'quoter_name' => 'James Valour',
                    'quoter_role' => '- Managing Partner',
                    'signature' => 'assets/images/signature.png',
                ],
            ],
            [
                'section_key' => 'features',
                'title' => 'Some few steps that you need to get the best services from Valour Chambers',
                'button_text' => 'Contact with us',
                'button_link' => '/contact',
                'sort_order' => 3,
                'extra' => ['items' => [
                    ['icon' => 'flaticon-standard', 'title' => 'Skilled Attorneys', 'text' => 'Our attorneys bring decades of combined experience across every major practice area.'],
                    ['icon' => 'flaticon-balance', 'title' => 'Legal Defence', 'text' => 'Robust, well-prepared representation focused on protecting your interests.'],
                    ['icon' => 'flaticon-mace', 'title' => '99% case win', 'text' => 'A proven track record of favourable outcomes for our clients.'],
                ]],
            ],
            [
                'section_key' => 'services',
                'title' => 'Legal Practice Areas',
                'subtitle' => 'What we are expert at',
                'body' => 'We offer comprehensive legal services across a wide range of practice areas, tailored to your needs.',
                'sort_order' => 4,
                'extra' => [
                    'quote' => 'It showed a lady fitted out with a fur hat and fur boa who sat upright, raising a heavy fur muff that covered the whole of her lower arm towards',
                    'quote_author' => 'James Valour',
                    'quote_role' => 'Managing Partner',
                ],
            ],
            [
                'section_key' => 'case_studies',
                'title' => 'Recent Case Studies',
                'subtitle' => 'Here Our Best Work',
                'body' => 'A selection of recent matters and the results we achieved for our clients.',
                'sort_order' => 5,
            ],
            [
                'section_key' => 'testimonials',
                'title' => 'What our Clients say About us',
                'subtitle' => 'Testimonials',
                'body' => 'Hear from the clients we have proudly represented.',
                'sort_order' => 6,
            ],
            [
                'section_key' => 'cta',
                'title' => '+1 800 555 0100',
                'subtitle' => 'Call us 24/7',
                'image' => 'assets/images/cta-logo.png',
                'button_text' => 'Make An Appointment',
                'button_link' => '/consultation',
                'sort_order' => 7,
            ],
            [
                'section_key' => 'team',
                'title' => 'Meet Our Expert Attorneys',
                'subtitle' => 'Our Team',
                'body' => 'A dedicated team of legal professionals committed to your success.',
                'sort_order' => 8,
            ],
            [
                'section_key' => 'contact',
                'title' => 'Need Consultancy, Request A Free Quote',
                'subtitle' => 'Contact form',
                'body' => 'Get in touch with our team and we will respond within one business day.',
                'sort_order' => 9,
            ],
            [
                'section_key' => 'blog',
                'title' => 'Check Our Latest Tips & News',
                'subtitle' => 'Latest Blog',
                'body' => 'News, updates and guidance from our attorneys.',
                'sort_order' => 10,
            ],
        ];

        foreach ($sections as $data) {
            PageSection::updateOrCreate(
                ['page_key' => 'home', 'section_key' => $data['section_key']],
                array_merge(['is_active' => true], $data)
            );
        }
    }
}
