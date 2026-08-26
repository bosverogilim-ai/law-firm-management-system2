<?php

namespace Database\Seeders;

use App\Models\Attorney;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Career;
use App\Models\CaseStudy;
use App\Models\Faq;
use App\Models\OfficeLocation;
use App\Models\PracticeArea;
use App\Models\Resource;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class WebsiteContentSeeder extends Seeder
{
    public function run(): void
    {
        // ---------------- Practice Areas ----------------
        $areas = [
            ['Real Estate Law', 'real-estate-law', 'flaticon-home', 'Comprehensive counsel on property transactions, leasing, zoning and real estate disputes.'],
            ['Criminal Law', 'criminal-law', 'flaticon-handcuffs', 'Robust criminal defence protecting your rights at every stage of the process.'],
            ['Education Law', 'education-law', 'flaticon-mortarboard', 'Advising students, parents and institutions on the full spectrum of education law.'],
            ['Family Law', 'family-law', 'flaticon-family', 'Compassionate, practical guidance through divorce, custody and family matters.'],
            ['Business Law', 'business-law', 'flaticon-buildings', 'Strategic legal support for companies from formation through complex transactions.'],
            ['Insurance Defence', 'insurance-defence', 'flaticon-insurance', 'Experienced defence of insurers and policyholders in coverage disputes.'],
        ];
        foreach ($areas as $i => [$title, $slug, $icon, $excerpt]) {
            PracticeArea::updateOrCreate(['slug' => $slug], [
                'title' => $title,
                'icon' => $icon,
                'image' => 'assets/images/service-single/img-' . (($i % 5) + 1) . '.jpg',
                'excerpt' => $excerpt,
                'body' => "<p>{$excerpt}</p><p>At Valour Chambers our {$title} practice combines deep expertise with a client-first approach. We guide you through every step, anticipate challenges, and pursue the strongest possible outcome on your behalf.</p><p>Our attorneys have represented individuals and organisations in matters of every complexity, earning a reputation for diligence, integrity and results.</p>",
                'sort_order' => $i,
                'is_active' => true,
                'is_featured' => $i < 4,
            ]);
        }

        // ---------------- Attorneys ----------------
        $lawyerUsers = User::whereHas('role', fn ($q) => $q->where('name', 'lawyer'))->get();
        $attorneyData = [
            ['James Valour', 'Senior Partner', 'real-estate-law', 'business-law'],
            ['Olivia Bennett', 'Associate Attorney', 'family-law', 'education-law'],
            ['Daniel Cole', 'Partner', 'criminal-law', 'insurance-defence'],
            ['Sophia Reyes', 'Senior Associate', 'education-law', 'family-law'],
        ];
        foreach ($attorneyData as $i => [$name, $title, $pa1, $pa2]) {
            $att = Attorney::updateOrCreate(['slug' => Str::slug($name)], [
                'user_id' => $lawyerUsers->firstWhere('name', $name)?->id,
                'name' => $name,
                'title' => $title,
                'photo' => 'assets/images/team/img-' . (($i % 4) + 1) . '.jpg',
                'email' => Str::slug($name, '.') . '@valourchambers.com',
                'phone' => '+1 800 555 01' . str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                'excerpt' => "{$title} with a track record of exceptional client outcomes.",
                'bio' => "<p>{$name} is a {$title} at Valour Chambers, bringing years of focused experience and a relentless commitment to client success. Known for a meticulous, strategic approach, {$name} has guided clients through some of their most challenging legal matters.</p>",
                'linkedin' => 'https://linkedin.com',
                'twitter' => 'https://twitter.com',
                'facebook' => 'https://facebook.com',
                'education' => ['LL.B, State University', 'LL.M, National Law School'],
                'experience' => ['15+ years of legal practice', 'Member of the State Bar Association'],
                'sort_order' => $i,
                'is_active' => true,
            ]);
            $ids = PracticeArea::whereIn('slug', [$pa1, $pa2])->pluck('id');
            $att->practiceAreas()->sync($ids);
        }

        // ---------------- Testimonials ----------------
        $testi = [
            ['Robert Hayes', 'Property Developer', 'Valour Chambers handled our complex real estate transaction flawlessly. Professional, responsive and genuinely invested in our success.'],
            ['Maria Gonzalez', 'Parent', 'When our family needed guidance during a difficult time, their compassion and expertise made all the difference.'],
            ['Thomas Wright', 'Business Owner', 'Outstanding corporate counsel. They protected our interests and delivered results beyond our expectations.'],
            ['Linda Carter', 'Educator', 'Their knowledge of education law is unmatched. I felt heard, supported and confident throughout.'],
        ];
        foreach ($testi as $i => [$name, $role, $content]) {
            Testimonial::updateOrCreate(['client_name' => $name], [
                'client_title' => $role,
                'photo' => 'assets/images/testimonials/img-' . (($i % 2) + 1) . '.jpg',
                'content' => $content,
                'rating' => 5,
                'sort_order' => $i,
                'is_active' => true,
            ]);
        }

        // ---------------- FAQs ----------------
        $faqs = [
            ['General', 'How do I book an initial consultation?', 'You can book a free consultation through our online booking form, by phone, or by visiting any of our offices. We will match you with the most suitable attorney for your matter.'],
            ['General', 'What areas of law does Valour Chambers practice?', 'We provide full-service representation across real estate, criminal, education, family, business and insurance defence law, among others.'],
            ['Fees', 'How are your legal fees structured?', 'Fees vary by matter and may be hourly, fixed-fee or contingency-based. We discuss all fees transparently during your initial consultation.'],
            ['Cases', 'How long will my case take?', 'Timelines depend on the complexity of your matter. Your attorney will give you a realistic estimate and keep you updated at every stage via the secure client portal.'],
            ['Portal', 'Can I track my case online?', 'Yes. Every client receives secure portal access to track case progress, view documents, message their legal team and manage appointments and invoices.'],
        ];
        foreach ($faqs as $i => [$cat, $q, $a]) {
            Faq::updateOrCreate(['question' => $q], ['category' => $cat, 'answer' => $a, 'sort_order' => $i, 'is_active' => true]);
        }

        // ---------------- Blog ----------------
        $cats = ['Legal Insights', 'Firm News', 'Case Law', 'Guides'];
        $catModels = collect($cats)->map(fn ($c) => BlogCategory::updateOrCreate(['slug' => Str::slug($c)], ['name' => $c]));
        $author = User::whereHas('role', fn ($q) => $q->where('name', 'lawyer'))->first();
        $posts = [
            'Understanding Your Rights During a Property Dispute',
            'Five Things to Know Before Filing for Divorce',
            'How Education Law Protects Students and Families',
            'A Practical Guide to Criminal Defence Proceedings',
            'Key Considerations When Starting a New Business',
            'What to Expect During Your First Legal Consultation',
        ];
        foreach ($posts as $i => $title) {
            BlogPost::updateOrCreate(['slug' => Str::slug($title)], [
                'blog_category_id' => $catModels[$i % count($cats)]->id,
                'author_id' => $author?->id,
                'title' => $title,
                'featured_image' => 'assets/images/blog/img-' . ([1, 2, 4, 5, 6][$i % 5]) . '.jpg',
                'excerpt' => 'Practical, plain-English insight from the attorneys at Valour Chambers to help you make informed decisions.',
                'body' => "<p>{$title}.</p><p>In this article, our attorneys break down what you need to know, the common pitfalls to avoid, and how Valour Chambers can support you. Legal matters can feel overwhelming, but with the right guidance you can move forward with confidence.</p><p>If you have questions about your specific situation, we encourage you to book a free consultation with our team.</p>",
                'tags' => ['law', 'advice', 'valour-chambers'],
                'is_published' => true,
                'published_at' => now()->subDays(($i + 1) * 3),
                'views' => rand(50, 800),
            ]);
        }

        // ---------------- Case Studies ----------------
        $cases = [
            ['Landmark Real Estate Settlement', 'real-estate-law', 'Won - $2.4M Recovery'],
            ['Successful Criminal Defence', 'criminal-law', 'Charges Dismissed'],
            ['Education Rights Victory', 'education-law', 'Favourable Ruling'],
            ['Amicable Family Resolution', 'family-law', 'Settled out of court'],
            ['Corporate Acquisition Closed', 'business-law', 'Deal Closed - $5M'],
            ['Insurance Coverage Dispute Won', 'insurance-defence', 'Full Coverage Secured'],
        ];
        foreach ($cases as $i => [$title, $paSlug, $result]) {
            CaseStudy::updateOrCreate(['slug' => Str::slug($title)], [
                'practice_area_id' => PracticeArea::where('slug', $paSlug)->value('id'),
                'title' => $title,
                'client_name' => 'Confidential',
                'image' => 'assets/images/case-studies/img-' . (($i % 7) + 1) . '.jpg',
                'excerpt' => 'A challenging matter resolved through strategy, diligence and deep legal expertise.',
                'body' => "<p>Our client came to us facing a difficult situation. Through careful analysis, strategic planning and tenacious advocacy, the Valour Chambers team secured an outstanding result: {$result}.</p>",
                'result' => $result,
                'case_date' => now()->subMonths($i + 1),
                'is_featured' => $i < 3,
                'is_active' => true,
                'sort_order' => $i,
            ]);
        }

        // ---------------- Careers ----------------
        Career::updateOrCreate(['slug' => 'associate-attorney'], [
            'title' => 'Associate Attorney', 'location' => 'Boston, USA', 'type' => 'Full-time',
            'department' => 'Litigation', 'summary' => 'Join our growing litigation team.',
            'description' => '<p>We are seeking a driven Associate Attorney to join our litigation practice.</p>',
            'requirements' => '<ul><li>J.D. and active bar admission</li><li>2+ years of litigation experience</li><li>Excellent written and oral advocacy</li></ul>',
            'closing_date' => now()->addMonths(2), 'is_open' => true,
        ]);
        Career::updateOrCreate(['slug' => 'legal-assistant'], [
            'title' => 'Legal Assistant', 'location' => 'New York, USA', 'type' => 'Full-time',
            'department' => 'Administration', 'summary' => 'Support our attorneys and clients.',
            'description' => '<p>Provide administrative and case support to our attorneys.</p>',
            'requirements' => '<ul><li>2+ years in a legal support role</li><li>Strong organisation skills</li></ul>',
            'closing_date' => now()->addMonths(1), 'is_open' => true,
        ]);

        // ---------------- Office Locations ----------------
        $offices = [
            ['Boston Head Office', '45 New Avenue, Boston Town', 'Boston', 'USA', '+1 800 555 0100'],
            ['New York Office', '12 Liberty Street', 'New York', 'USA', '+1 800 555 0200'],
            ['Chicago Office', '88 Lakeshore Drive', 'Chicago', 'USA', '+1 800 555 0300'],
        ];
        foreach ($offices as $i => [$name, $addr, $city, $country, $phone]) {
            OfficeLocation::updateOrCreate(['name' => $name], [
                'address' => $addr, 'city' => $city, 'country' => $country, 'phone' => $phone,
                'email' => Str::slug($city) . '@valourchambers.com', 'hours' => 'Mon - Fri: 9AM - 6PM',
                'is_active' => true, 'sort_order' => $i,
            ]);
        }

        // ---------------- Resources ----------------
        $resources = [
            ['Client Intake Form', 'forms', 'A standard intake form for new clients.'],
            ['Power of Attorney Template', 'templates', 'A general power of attorney template.'],
            ['Guide to the Litigation Process', 'guides', 'An overview of what to expect in litigation.'],
        ];
        foreach ($resources as $i => [$title, $cat, $desc]) {
            Resource::updateOrCreate(['slug' => Str::slug($title)], [
                'title' => $title, 'category' => $cat, 'description' => $desc,
                'file_type' => 'pdf', 'is_public' => true, 'is_active' => true, 'downloads' => rand(5, 120),
            ]);
        }
    }
}
