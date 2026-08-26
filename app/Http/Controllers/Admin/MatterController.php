<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\CaseNote;
use App\Models\Client;
use App\Models\Matter;
use App\Models\PracticeArea;
use App\Models\User;
use Illuminate\Http\Request;

class MatterController extends Controller
{
    public function index(Request $request)
    {
        $query = Matter::with('client', 'practiceArea', 'leadLawyer')->latest();
        if ($s = $request->get('status')) {
            $query->where('status', $s);
        }
        if ($q = $request->get('q')) {
            $query->where(fn ($w) => $w->where('title', 'like', "%$q%")->orWhere('matter_ref', 'like', "%$q%"));
        }
        return view('admin.matters.index', [
            'matters'  => $query->paginate(15)->withQueryString(),
            'statuses' => Matter::statuses(),
        ]);
    }

    public function show(Matter $matter)
    {
        $matter->load('client', 'practiceArea', 'leadLawyer', 'team', 'notes.user', 'courtDates', 'deadlines', 'documents', 'tasks', 'invoices');
        return view('admin.matters.show', compact('matter'));
    }

    public function create()
    {
        return view('admin.matters.form', $this->formData(new Matter));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['matter_ref'] = 'MAT-' . now()->year . '-' . str_pad((string) (Matter::whereYear('created_at', now()->year)->count() + 1), 3, '0', STR_PAD_LEFT);
        $matter = Matter::create($data);
        return redirect()->route('admin.matters.show', $matter)->with('success', 'Matter created.');
    }

    public function edit(Matter $matter)
    {
        return view('admin.matters.form', $this->formData($matter));
    }

    public function update(Request $request, Matter $matter)
    {
        $matter->update($this->validateData($request));
        return redirect()->route('admin.matters.show', $matter)->with('success', 'Matter updated.');
    }

    public function addNote(Request $request, Matter $matter)
    {
        $data = $request->validate(['body' => 'required|string', 'is_private' => 'nullable|boolean']);
        CaseNote::create([
            'matter_id' => $matter->id,
            'user_id'   => $request->user()->id,
            'body'      => $data['body'],
            'is_private'=> $request->boolean('is_private'),
        ]);
        return back()->with('success', 'Note added.');
    }

    public function destroy(Matter $matter)
    {
        $matter->delete();
        return redirect()->route('admin.matters.index')->with('success', 'Matter deleted.');
    }

    protected function formData(Matter $matter): array
    {
        return [
            'matter'        => $matter,
            'clients'       => Client::pluck('name', 'id'),
            'practiceAreas' => PracticeArea::pluck('title', 'id'),
            'lawyers'       => User::whereHas('role', fn ($q) => $q->whereIn('name', ['lawyer', 'admin', 'super-admin']))->pluck('name', 'id'),
            'branches'      => Branch::pluck('name', 'id'),
            'statuses'      => Matter::statuses(),
        ];
    }

    protected function validateData(Request $request): array
    {
        return $request->validate([
            'title'            => 'required|string|max:200',
            'client_id'        => 'required|exists:clients,id',
            'practice_area_id' => 'nullable|exists:practice_areas,id',
            'lead_lawyer_id'   => 'nullable|exists:users,id',
            'branch_id'        => 'nullable|exists:branches,id',
            'description'      => 'nullable|string',
            'status'           => 'required|string',
            'priority'         => 'required|in:low,medium,high,urgent',
            'court'            => 'nullable|string|max:150',
            'case_number'      => 'nullable|string|max:100',
            'opposing_party'   => 'nullable|string|max:150',
            'opposing_counsel' => 'nullable|string|max:150',
            'opened_date'      => 'nullable|date',
            'estimated_value'  => 'nullable|numeric',
        ]);
    }
}
