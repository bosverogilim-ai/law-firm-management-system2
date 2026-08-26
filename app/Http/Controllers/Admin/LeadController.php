<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\PracticeArea;
use App\Models\User;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function index(Request $request)
    {
        $query = Lead::with('practiceArea', 'assignedTo')->latest();
        if ($s = $request->get('status')) {
            $query->where('status', $s);
        }
        return view('admin.leads.index', [
            'leads'      => $query->paginate(15)->withQueryString(),
            'statuses'   => ['new' => 'New Lead', 'contacted' => 'Contacted', 'consultation_booked' => 'Consultation Booked', 'converted' => 'Converted', 'lost' => 'Lost'],
            'pipeline'   => Lead::selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status'),
        ]);
    }

    public function create()
    {
        return view('admin.leads.form', $this->formData(new Lead));
    }

    public function store(Request $request)
    {
        Lead::create($this->validateData($request));
        return redirect()->route('admin.leads.index')->with('success', 'Lead created.');
    }

    public function edit(Lead $lead)
    {
        return view('admin.leads.form', $this->formData($lead));
    }

    public function update(Request $request, Lead $lead)
    {
        $lead->update($this->validateData($request));
        return redirect()->route('admin.leads.index')->with('success', 'Lead updated.');
    }

    public function destroy(Lead $lead)
    {
        $lead->delete();
        return back()->with('success', 'Lead deleted.');
    }

    protected function formData(Lead $lead): array
    {
        return [
            'lead'          => $lead,
            'practiceAreas' => PracticeArea::pluck('title', 'id'),
            'lawyers'       => User::whereHas('role', fn ($q) => $q->whereIn('name', ['lawyer', 'admin']))->pluck('name', 'id'),
        ];
    }

    protected function validateData(Request $request): array
    {
        return $request->validate([
            'name'             => 'required|string|max:150',
            'email'            => 'nullable|email|max:150',
            'phone'            => 'nullable|string|max:50',
            'company'          => 'nullable|string|max:150',
            'source'           => 'nullable|string|max:100',
            'practice_area_id' => 'nullable|exists:practice_areas,id',
            'status'           => 'required|in:new,contacted,consultation_booked,converted,lost',
            'value'            => 'nullable|integer',
            'assigned_to'      => 'nullable|exists:users,id',
            'notes'            => 'nullable|string',
            'next_follow_up_at'=> 'nullable|date',
        ]);
    }
}
