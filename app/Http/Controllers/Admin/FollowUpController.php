<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\Request;

class FollowUpController extends Controller
{
    public function index()
    {
        // Leads with a scheduled follow-up date double as the follow-up reminder list.
        return view('admin.follow-ups.index', [
            'due'      => Lead::with('assignedTo')->whereNotNull('next_follow_up_at')
                            ->where('next_follow_up_at', '<=', now())
                            ->whereNotIn('status', ['converted', 'lost'])
                            ->orderBy('next_follow_up_at')->get(),
            'upcoming' => Lead::with('assignedTo')->whereNotNull('next_follow_up_at')
                            ->where('next_follow_up_at', '>', now())
                            ->whereNotIn('status', ['converted', 'lost'])
                            ->orderBy('next_follow_up_at')->get(),
        ]);
    }

    public function complete(Request $request, Lead $lead)
    {
        $data = $request->validate([
            'status'            => 'nullable|in:new,contacted,consultation_booked,converted,lost',
            'next_follow_up_at' => 'nullable|date',
        ]);
        $lead->update([
            'status'            => $data['status'] ?? $lead->status,
            'next_follow_up_at' => $data['next_follow_up_at'] ?? null,
        ]);
        return back()->with('success', 'Follow-up updated.');
    }
}
