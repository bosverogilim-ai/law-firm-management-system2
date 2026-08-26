<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmailCampaign;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class EmailCampaignController extends Controller
{
    public function index()
    {
        return view('admin.campaigns.index', [
            'campaigns'   => EmailCampaign::latest()->paginate(15),
            'subscribers' => NewsletterSubscriber::where('is_active', true)->count(),
        ]);
    }

    public function create()
    {
        return view('admin.campaigns.form', ['campaign' => new EmailCampaign]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['created_by'] = $request->user()->id;
        $data['status'] = 'draft';
        EmailCampaign::create($data);
        return redirect()->route('admin.campaigns.index')->with('success', 'Campaign saved as draft.');
    }

    public function edit(EmailCampaign $campaign)
    {
        return view('admin.campaigns.form', ['campaign' => $campaign]);
    }

    public function update(Request $request, EmailCampaign $campaign)
    {
        $campaign->update($this->validateData($request));
        return redirect()->route('admin.campaigns.index')->with('success', 'Campaign updated.');
    }

    public function send(EmailCampaign $campaign)
    {
        $recipients = NewsletterSubscriber::where('is_active', true)->pluck('email');
        try {
            foreach ($recipients as $email) {
                Mail::html($campaign->body, function ($m) use ($email, $campaign) {
                    $m->to($email)->subject($campaign->subject);
                });
            }
            $campaign->update([
                'status'           => 'sent',
                'sent_at'          => now(),
                'recipients_count' => $recipients->count(),
            ]);
            return back()->with('success', "Campaign sent to {$recipients->count()} subscriber(s).");
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'Failed to send campaign.');
        }
    }

    public function destroy(EmailCampaign $campaign)
    {
        $campaign->delete();
        return back()->with('success', 'Campaign deleted.');
    }

    protected function validateData(Request $request): array
    {
        return $request->validate([
            'name'         => 'required|string|max:150',
            'subject'      => 'required|string|max:200',
            'body'         => 'required|string',
            'audience'     => 'nullable|string|max:50',
            'scheduled_at' => 'nullable|date',
        ]);
    }
}
