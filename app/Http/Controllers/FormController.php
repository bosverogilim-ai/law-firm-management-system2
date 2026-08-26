<?php

namespace App\Http\Controllers;

use App\Mail\ConsultationConfirmation;
use App\Mail\ContactAcknowledgement;
use App\Mail\NewEnquiryNotification;
use App\Models\Career;
use App\Models\ConsultationBooking;
use App\Models\ContactEnquiry;
use App\Models\JobApplication;
use App\Models\Lead;
use App\Models\NewsletterSubscriber;
use App\Models\SiteSetting;
use App\Support\PrivateFiles;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class FormController extends Controller
{
    public function contact(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:150',
            'email'   => 'required|email|max:150',
            'phone'   => 'nullable|string|max:50',
            'subject' => 'nullable|string|max:200',
            'message' => 'required|string|max:5000',
        ]);
        $data['ip_address'] = $request->ip();
        $data['status'] = 'new';
        $enquiry = ContactEnquiry::create($data);

        // Acknowledge the sender + notify the firm (mail driver = log in demo)
        try {
            Mail::to($enquiry->email)->send(new ContactAcknowledgement($enquiry));
            $admin = SiteSetting::get('contact_email', 'info@valourchambers.com');
            Mail::to($admin)->send(new NewEnquiryNotification($enquiry));
        } catch (\Throwable $e) {
            report($e);
        }

        return back()->with('success', 'Thank you for contacting Valour Chambers. We will respond shortly.');
    }

    public function consultation(Request $request)
    {
        $data = $request->validate([
            'name'             => 'required|string|max:150',
            'email'            => 'required|email|max:150',
            'phone'            => 'nullable|string|max:50',
            'practice_area_id' => 'nullable|exists:practice_areas,id',
            'attorney_id'      => 'nullable|exists:attorneys,id',
            'preferred_date'   => 'nullable|date',
            'preferred_time'   => 'nullable|string|max:50',
            'message'          => 'nullable|string|max:5000',
        ]);
        $data['status'] = 'pending';
        $booking = ConsultationBooking::create($data);

        // Mirror into CRM as a lead
        Lead::create([
            'name'             => $booking->name,
            'email'            => $booking->email,
            'phone'            => $booking->phone,
            'source'          => 'website',
            'practice_area_id' => $booking->practice_area_id,
            'status'           => 'consultation_booked',
        ]);

        try {
            Mail::to($booking->email)->send(new ConsultationConfirmation($booking));
        } catch (\Throwable $e) {
            report($e);
        }

        return back()->with('success', 'Your consultation request has been received. Our team will confirm your appointment soon.');
    }

    public function newsletter(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email|max:150',
            'name'  => 'nullable|string|max:150',
        ]);
        NewsletterSubscriber::updateOrCreate(
            ['email' => $data['email']],
            ['name' => $data['name'] ?? null, 'is_active' => true, 'token' => Str::random(40), 'unsubscribed_at' => null]
        );

        return back()->with('success', 'You have been subscribed to our newsletter.');
    }

    public function applyCareer(Request $request, Career $career)
    {
        $data = $request->validate([
            'name'         => 'required|string|max:150',
            'email'        => 'required|email|max:150',
            'phone'        => 'nullable|string|max:50',
            'cover_letter' => 'nullable|string|max:5000',
            'resume'       => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $path = null;
        if ($request->hasFile('resume')) {
            $path = PrivateFiles::store($request->file('resume'), 'uploads/applications');
        }

        JobApplication::create([
            'career_id'    => $career->id,
            'name'         => $data['name'],
            'email'        => $data['email'],
            'phone'        => $data['phone'] ?? null,
            'cover_letter' => $data['cover_letter'] ?? null,
            'resume_path'  => $path,
            'status'       => 'new',
        ]);

        return back()->with('success', 'Your application has been submitted. Thank you for your interest in Valour Chambers.');
    }
}
