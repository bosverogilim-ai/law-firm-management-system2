<?php

namespace Database\Seeders;

use App\Models\ComplianceItem;
use App\Models\Document;
use App\Models\EmailCampaign;
use App\Models\PerformanceReview;
use App\Models\Referral;
use App\Models\User;
use App\Models\WorkflowRule;
use Illuminate\Database\Seeder;

class EnterpriseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@valourchambers.com')->first();
        $lawyer = User::where('email', 'lawyer@valourchambers.com')->first();
        $staff = User::where('email', 'staff@valourchambers.com')->first();

        // Referrals
        Referral::firstOrCreate(['referrer_name' => 'Dr. Alan Pierce'], [
            'referrer_contact' => 'alan@example.com', 'referred_name' => 'Hannah Pierce',
            'referred_contact' => 'hannah@example.com', 'status' => 'new', 'notes' => 'Referred for a family matter.',
        ]);
        Referral::firstOrCreate(['referrer_name' => 'Acme Corp'], [
            'referrer_contact' => 'legal@acme.com', 'referred_name' => 'Beacon Ltd',
            'referred_contact' => 'info@beacon.com', 'status' => 'converted',
        ]);

        // Compliance register
        $compliance = [
            ['Annual AML Risk Assessment', 'AML', 'annually', 'compliant'],
            ['Client KYC Verification Review', 'KYC', 'quarterly', 'in_progress'],
            ['Data Protection (GDPR) Audit', 'data-protection', 'annually', 'pending'],
            ['Professional Indemnity Insurance Renewal', 'licensing', 'annually', 'pending'],
        ];
        foreach ($compliance as [$title, $cat, $freq, $status]) {
            ComplianceItem::firstOrCreate(['title' => $title], [
                'category' => $cat, 'frequency' => $freq, 'status' => $status,
                'due_date' => now()->addMonths(rand(1, 6)), 'responsible_id' => $admin?->id,
            ]);
        }

        // Performance reviews
        PerformanceReview::firstOrCreate(['user_id' => $staff?->id, 'period' => 'Q1 2026'], [
            'reviewer_id' => $admin?->id, 'rating' => 4,
            'strengths' => 'Excellent client communication and reliability.',
            'improvements' => 'Could take on more complex case preparation.',
            'goals' => 'Lead document management for two new matters.',
            'status' => 'completed', 'review_date' => now()->subDays(20),
        ]);

        // Workflow automation rules
        WorkflowRule::firstOrCreate(['name' => 'Welcome task on new matter'], [
            'trigger_event' => 'matter.created', 'action' => 'create_task',
            'description' => 'Automatically create an onboarding task whenever a new matter is opened.',
            'is_active' => true,
        ]);
        WorkflowRule::firstOrCreate(['name' => 'Notify on overdue invoice'], [
            'trigger_event' => 'invoice.overdue', 'action' => 'notify_user',
            'description' => 'Alert the accounts team when an invoice becomes overdue.',
            'is_active' => true,
        ]);

        // Document repository — a couple of templates / precedents
        Document::firstOrCreate(['title' => 'Standard Engagement Letter'], [
            'uploaded_by' => $lawyer?->id, 'category' => 'template', 'file_path' => 'assets/images/about.jpg',
            'file_type' => 'docx', 'is_template' => true, 'is_private' => true,
        ]);
        Document::firstOrCreate(['title' => 'Settlement Agreement Precedent'], [
            'uploaded_by' => $lawyer?->id, 'category' => 'precedent', 'file_path' => 'assets/images/about.jpg',
            'file_type' => 'pdf', 'is_precedent' => true, 'is_private' => true,
        ]);

        // A draft email campaign
        EmailCampaign::firstOrCreate(['name' => 'Quarterly Legal Insights'], [
            'subject' => 'Your Quarterly Legal Update from Valour Chambers',
            'body' => '<h2>Legal Insights</h2><p>The latest updates and guidance from our attorneys.</p>',
            'audience' => 'subscribers', 'status' => 'draft', 'created_by' => $admin?->id,
        ]);
    }
}
