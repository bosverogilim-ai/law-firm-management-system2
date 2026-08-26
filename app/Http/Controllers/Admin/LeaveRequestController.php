<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Http\Request;

class LeaveRequestController extends Controller
{
    public function index(Request $request)
    {
        $query = LeaveRequest::with('user', 'approver')->latest();
        if ($s = $request->get('status')) {
            $query->where('status', $s);
        }
        return view('admin.hr.leave', [
            'requests' => $query->paginate(15)->withQueryString(),
            'staff'    => User::where('is_active', true)->whereHas('role', fn ($q) => $q->whereIn('name', ['lawyer', 'staff', 'admin']))->pluck('name', 'id'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id'    => 'required|exists:users,id',
            'type'       => 'required|string',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'reason'     => 'nullable|string',
        ]);
        $data['status'] = 'pending';
        LeaveRequest::create($data);
        return back()->with('success', 'Leave request submitted.');
    }

    public function update(Request $request, LeaveRequest $leave)
    {
        $data = $request->validate(['status' => 'required|in:pending,approved,rejected']);
        $leave->update(['status' => $data['status'], 'approved_by' => $request->user()->id]);
        return back()->with('success', 'Leave request updated.');
    }

    public function destroy(LeaveRequest $leave)
    {
        $leave->delete();
        return back()->with('success', 'Leave request deleted.');
    }
}
