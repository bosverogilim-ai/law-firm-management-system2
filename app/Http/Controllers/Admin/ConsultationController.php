<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ConsultationBooking;
use App\Models\User;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    public function index(Request $request)
    {
        $query = ConsultationBooking::with('practiceArea', 'assignedTo')->latest();
        if ($s = $request->get('status')) {
            $query->where('status', $s);
        }
        return view('admin.consultations.index', [
            'consultations' => $query->paginate(15)->withQueryString(),
            'lawyers'       => User::whereHas('role', fn ($q) => $q->whereIn('name', ['lawyer', 'admin']))->get(),
        ]);
    }

    public function update(Request $request, ConsultationBooking $consultation)
    {
        $consultation->update($request->validate([
            'status'      => 'required|in:pending,confirmed,completed,cancelled',
            'assigned_to' => 'nullable|exists:users,id',
        ]));
        return back()->with('success', 'Consultation updated.');
    }

    public function destroy(ConsultationBooking $consultation)
    {
        $consultation->delete();
        return back()->with('success', 'Consultation deleted.');
    }
}
