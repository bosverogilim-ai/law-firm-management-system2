<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Branch;
use App\Models\CaseNote;
use App\Models\Client;
use App\Models\ConsultationBooking;
use App\Models\ContactEnquiry;
use App\Models\CourtDate;
use App\Models\Deadline;
use App\Models\Document;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Lead;
use App\Models\Matter;
use App\Models\Message;
use App\Models\NotificationFeed;
use App\Models\Payment;
use App\Models\PracticeArea;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OperationsSeeder extends Seeder
{
    public function run(): void
    {
        $clientUser = User::where('email', 'client@valourchambers.com')->first();
        $lawyer = User::where('email', 'lawyer@valourchambers.com')->first();
        $staff = User::where('email', 'staff@valourchambers.com')->first();
        $hq = Branch::where('is_head_office', true)->first();
        $realEstate = PracticeArea::where('slug', 'real-estate-law')->first();
        $family = PracticeArea::where('slug', 'family-law')->first();

        // ---------------- Client ----------------
        $client = Client::updateOrCreate(['client_ref' => 'CL-1001'], [
            'user_id' => $clientUser?->id,
            'branch_id' => $hq?->id,
            'type' => 'individual',
            'name' => 'John Client',
            'email' => 'client@valourchambers.com',
            'phone' => '+1 800 555 0999',
            'address' => '23 Maple Street, Boston',
            'city' => 'Boston', 'country' => 'USA',
            'status' => 'active',
            'created_by' => $lawyer?->id,
        ]);

        // ---------------- Matters ----------------
        $matter1 = Matter::updateOrCreate(['matter_ref' => 'MAT-2026-001'], [
            'title' => 'Residential Property Purchase Dispute',
            'client_id' => $client->id,
            'practice_area_id' => $realEstate?->id,
            'lead_lawyer_id' => $lawyer?->id,
            'branch_id' => $hq?->id,
            'description' => 'Dispute arising from a residential property purchase agreement.',
            'status' => 'active', 'priority' => 'high',
            'court' => 'Boston District Court', 'case_number' => 'BDC-4521',
            'opposing_party' => 'Hartwell Properties LLC',
            'opened_date' => now()->subMonths(2),
            'estimated_value' => 250000,
        ]);
        $matter1->team()->syncWithoutDetaching([$lawyer->id => ['role_on_matter' => 'Lead'], $staff->id => ['role_on_matter' => 'Support']]);

        $matter2 = Matter::updateOrCreate(['matter_ref' => 'MAT-2026-002'], [
            'title' => 'Child Custody Arrangement',
            'client_id' => $client->id,
            'practice_area_id' => $family?->id,
            'lead_lawyer_id' => $lawyer?->id,
            'branch_id' => $hq?->id,
            'description' => 'Establishing a fair custody arrangement.',
            'status' => 'pending_court', 'priority' => 'medium',
            'court' => 'Boston Family Court',
            'opened_date' => now()->subMonth(),
            'estimated_value' => 40000,
        ]);

        // notes, court dates, deadlines
        CaseNote::create(['matter_id' => $matter1->id, 'user_id' => $lawyer->id, 'body' => 'Initial review complete. Strong position on contract breach.', 'is_private' => true]);
        CaseNote::create(['matter_id' => $matter1->id, 'user_id' => $lawyer->id, 'body' => 'Client provided signed purchase agreement and correspondence.', 'is_private' => false]);
        CourtDate::create(['matter_id' => $matter1->id, 'title' => 'Preliminary Hearing', 'court' => 'Boston District Court', 'hearing_at' => now()->addDays(14), 'status' => 'scheduled']);
        CourtDate::create(['matter_id' => $matter2->id, 'title' => 'Mediation Session', 'court' => 'Boston Family Court', 'hearing_at' => now()->addDays(21), 'status' => 'scheduled']);
        Deadline::create(['matter_id' => $matter1->id, 'title' => 'File response brief', 'due_at' => now()->addDays(7), 'priority' => 'high', 'assigned_to' => $lawyer->id]);
        Deadline::create(['matter_id' => $matter2->id, 'title' => 'Submit parenting plan', 'due_at' => now()->addDays(10), 'priority' => 'medium', 'assigned_to' => $lawyer->id]);

        // ---------------- Appointments ----------------
        Appointment::create(['client_id' => $client->id, 'matter_id' => $matter1->id, 'user_id' => $lawyer->id, 'title' => 'Case strategy meeting', 'starts_at' => now()->addDays(2)->setTime(10, 0), 'ends_at' => now()->addDays(2)->setTime(11, 0), 'location' => 'Boston Head Office', 'status' => 'confirmed']);
        Appointment::create(['client_id' => $client->id, 'matter_id' => $matter2->id, 'user_id' => $lawyer->id, 'title' => 'Document review', 'starts_at' => now()->addDays(5)->setTime(14, 0), 'ends_at' => now()->addDays(5)->setTime(15, 0), 'location' => 'Video Call', 'status' => 'scheduled']);

        // ---------------- Documents ----------------
        Document::create(['matter_id' => $matter1->id, 'client_id' => $client->id, 'uploaded_by' => $lawyer->id, 'title' => 'Purchase Agreement.pdf', 'category' => 'contract', 'file_path' => 'assets/images/about.jpg', 'file_type' => 'pdf', 'client_visible' => true, 'is_private' => true]);
        Document::create(['matter_id' => $matter2->id, 'client_id' => $client->id, 'uploaded_by' => $staff->id, 'title' => 'Parenting Plan Draft.pdf', 'category' => 'evidence', 'file_path' => 'assets/images/about.jpg', 'file_type' => 'pdf', 'client_visible' => true, 'is_private' => true]);

        // ---------------- Messages ----------------
        Message::create(['matter_id' => $matter1->id, 'sender_id' => $lawyer->id, 'recipient_id' => $clientUser->id, 'subject' => 'Welcome to your portal', 'body' => 'Welcome to Valour Chambers. You can use this secure portal to message our team, view documents and track your case.']);
        Message::create(['matter_id' => $matter1->id, 'sender_id' => $clientUser->id, 'recipient_id' => $lawyer->id, 'subject' => 'Re: Welcome', 'body' => 'Thank you, this is very helpful!']);

        // ---------------- Invoices ----------------
        $invoice = Invoice::updateOrCreate(['invoice_number' => 'INV-2026-001'], [
            'client_id' => $client->id, 'matter_id' => $matter1->id, 'branch_id' => $hq?->id,
            'issue_date' => now()->subDays(20), 'due_date' => now()->addDays(10),
            'subtotal' => 5000, 'tax' => 500, 'discount' => 0, 'total' => 5500, 'amount_paid' => 2500,
            'status' => 'partial', 'created_by' => $lawyer?->id,
        ]);
        InvoiceItem::updateOrCreate(['invoice_id' => $invoice->id, 'description' => 'Legal consultation & case review'], ['quantity' => 10, 'unit_price' => 350, 'amount' => 3500]);
        InvoiceItem::updateOrCreate(['invoice_id' => $invoice->id, 'description' => 'Document preparation'], ['quantity' => 5, 'unit_price' => 300, 'amount' => 1500]);
        Payment::updateOrCreate(['payment_ref' => 'PAY-2026-001'], ['invoice_id' => $invoice->id, 'client_id' => $client->id, 'amount' => 2500, 'paid_on' => now()->subDays(15), 'method' => 'bank_transfer', 'recorded_by' => $lawyer?->id]);

        // ---------------- Tasks ----------------
        Task::create(['title' => 'Prepare response brief', 'matter_id' => $matter1->id, 'assigned_to' => $lawyer->id, 'created_by' => $lawyer->id, 'status' => 'in_progress', 'priority' => 'high', 'due_date' => now()->addDays(7)]);
        Task::create(['title' => 'Collect client documents', 'matter_id' => $matter2->id, 'assigned_to' => $staff->id, 'created_by' => $lawyer->id, 'status' => 'todo', 'priority' => 'medium', 'due_date' => now()->addDays(4)]);
        Task::create(['title' => 'File court submission', 'matter_id' => $matter1->id, 'assigned_to' => $staff->id, 'created_by' => $lawyer->id, 'status' => 'completed', 'priority' => 'high', 'completed_at' => now()->subDays(2)]);

        // ---------------- Notifications ----------------
        if ($clientUser) {
            NotificationFeed::create(['user_id' => $clientUser->id, 'type' => 'info', 'title' => 'Welcome to Valour Chambers', 'body' => 'Your client portal is ready.']);
            NotificationFeed::create(['user_id' => $clientUser->id, 'type' => 'appointment', 'title' => 'Upcoming appointment', 'body' => 'You have a case strategy meeting in 2 days.']);
        }

        // ---------------- Leads ----------------
        Lead::create(['name' => 'Patricia Hill', 'email' => 'patricia@example.com', 'phone' => '+1 555 1212', 'source' => 'website', 'practice_area_id' => $realEstate?->id, 'status' => 'new', 'value' => 15000, 'assigned_to' => $lawyer?->id, 'next_follow_up_at' => now()->addDays(3)]);
        Lead::create(['name' => 'Greg Donovan', 'email' => 'greg@example.com', 'source' => 'referral', 'practice_area_id' => $family?->id, 'status' => 'contacted', 'value' => 8000, 'assigned_to' => $lawyer?->id]);
        Lead::create(['name' => 'Acme Corp', 'email' => 'legal@acme.com', 'company' => 'Acme Corp', 'source' => 'website', 'status' => 'consultation_booked', 'value' => 50000, 'assigned_to' => $lawyer?->id]);

        // ---------------- Consultations & Enquiries ----------------
        ConsultationBooking::create(['name' => 'Emily Stone', 'email' => 'emily@example.com', 'phone' => '+1 555 8888', 'practice_area_id' => $family?->id, 'preferred_date' => now()->addDays(4), 'preferred_time' => '11:00', 'message' => 'I would like advice on a custody matter.', 'status' => 'pending']);
        ConsultationBooking::create(['name' => 'Mark Lee', 'email' => 'mark@example.com', 'practice_area_id' => $realEstate?->id, 'preferred_date' => now()->addDays(6), 'status' => 'confirmed', 'assigned_to' => $lawyer?->id]);
        ContactEnquiry::create(['name' => 'Nancy Drew', 'email' => 'nancy@example.com', 'phone' => '+1 555 7777', 'subject' => 'General enquiry', 'message' => 'Do you offer fixed-fee services for simple wills?', 'status' => 'new']);
        ContactEnquiry::create(['name' => 'Paul Adams', 'email' => 'paul@example.com', 'subject' => 'Business law', 'message' => 'Need help reviewing a partnership agreement.', 'status' => 'new']);
    }
}
