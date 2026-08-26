<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['site_name', 'Valour Chambers', 'general', 'text'],
            ['tagline', 'Justice with Valour', 'general', 'text'],
            ['meta_description', 'Valour Chambers is a full-service law firm delivering exceptional, principled legal representation across real estate, criminal, education and family law.', 'seo', 'textarea'],
            ['contact_phone', '+1 800 555 0100', 'contact', 'text'],
            ['contact_email', 'info@valourchambers.com', 'contact', 'text'],
            ['contact_address', '45 New Avenue, Boston Town, USA', 'contact', 'text'],
            ['contact_whatsapp', '', 'contact', 'text'],
            ['whatsapp_message', 'Hello, I would like to make an enquiry.', 'contact', 'text'],
            ['office_hours', 'Mon - Fri: 9AM - 6PM', 'contact', 'text'],
            ['footer_about', 'Valour Chambers is a full-service law firm dedicated to providing exceptional legal representation with integrity, valour, and an unwavering commitment to our clients\' success.', 'general', 'textarea'],
            ['social_facebook', '', 'social', 'text'],
            ['social_twitter', '', 'social', 'text'],   // X
            ['social_linkedin', '', 'social', 'text'],
            ['social_instagram', '', 'social', 'text'],
            ['logo', '', 'branding', 'image'],
            ['footer_logo', '', 'branding', 'image'],
            ['favicon', '', 'branding', 'image'],
        ];

        foreach ($settings as [$key, $value, $group, $type]) {
            SiteSetting::updateOrCreate(['key' => $key], compact('value', 'group', 'type'));
        }
    }
}
