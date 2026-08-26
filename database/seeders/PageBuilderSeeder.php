<?php

namespace Database\Seeders;

use App\Models\PageSection;
use Illuminate\Database\Seeder;

class PageBuilderSeeder extends Seeder
{
    public function run(): void
    {
        // Editable banners for the primary public pages.
        $banners = [
            'about'          => ['About Us', 'Get to know Valour Chambers'],
            'practice-areas' => ['Practice Areas', 'Comprehensive legal services tailored to you'],
            'attorneys'      => ['Our Attorneys', 'Meet our experienced legal team'],
            'case-studies'   => ['Case Studies', 'Recent results we have achieved'],
            'testimonials'   => ['Testimonials', 'What our clients say about us'],
            'blog'           => ['Legal Insights', 'News, updates and guidance from our attorneys'],
            'faqs'           => ['Frequently Asked Questions', 'Answers to questions we hear most often'],
            'contact'        => ['Contact Us', 'We are here to help — get in touch'],
        ];
        foreach ($banners as $pageKey => [$title, $subtitle]) {
            PageSection::updateOrCreate(
                ['page_key' => $pageKey, 'section_key' => 'banner'],
                ['title' => $title, 'subtitle' => $subtitle, 'sort_order' => 0, 'is_active' => true]
            );
        }

        // About Us page content sections.
        $about = [
            [
                'section_key' => 'about',
                'subtitle' => 'About Valour Chambers',
                'title' => 'We are the most popular law firm with various law services!',
                'body' => 'For over two decades Valour Chambers has provided trusted, results-driven legal representation across every major practice area.',
                'image' => 'assets/images/about.jpg',
                'button_text' => 'Read More About us',
                'button_link' => '/contact',
                'sort_order' => 1,
                'extra' => [
                    'right_text' => 'Our attorneys combine deep expertise with a genuine commitment to our clients, delivering clear advice and strong advocacy at every step.',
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
                'sort_order' => 2,
                'extra' => ['items' => [
                    ['icon' => 'flaticon-standard', 'title' => 'Skilled Attorneys', 'text' => 'Decades of combined experience across every major practice area.'],
                    ['icon' => 'flaticon-balance', 'title' => 'Legal Defence', 'text' => 'Robust, well-prepared representation focused on your interests.'],
                    ['icon' => 'flaticon-mace', 'title' => '99% case win', 'text' => 'A proven track record of favourable client outcomes.'],
                ]],
            ],
            [
                'section_key' => 'cta',
                'subtitle' => 'Call us 24/7',
                'title' => '+1 800 555 0100',
                'image' => 'assets/images/cta-logo.png',
                'button_text' => 'Make An Appointment',
                'button_link' => '/consultation',
                'sort_order' => 3,
            ],
        ];
        foreach ($about as $data) {
            PageSection::updateOrCreate(
                ['page_key' => 'about', 'section_key' => $data['section_key']],
                array_merge(['is_active' => true], $data)
            );
        }
    }
}
