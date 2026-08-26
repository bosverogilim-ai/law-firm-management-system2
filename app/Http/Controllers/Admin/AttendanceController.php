<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\User;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->date('date') ?? now()->toDateString();
        return view('admin.hr.attendance', [
            'date'    => \Illuminate\Support\Carbon::parse($date),
            'records' => AttendanceRecord::with('user')->whereDate('work_date', $date)->get()->keyBy('user_id'),
            'staff'   => User::where('is_active', true)->whereHas('role', fn ($q) => $q->whereIn('name', ['lawyer', 'staff', 'admin']))->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id'   => 'required|exists:users,id',
            'work_date' => 'required|date',
            'status'    => 'required|in:present,absent,leave,remote,late',
            'clock_in'  => 'nullable',
            'clock_out' => 'nullable',
            'notes'     => 'nullable|string',
        ]);

        AttendanceRecord::updateOrCreate(
            ['user_id' => $data['user_id'], 'work_date' => $data['work_date']],
            [
                'status'    => $data['status'],
                'clock_in'  => $data['clock_in'] ? $data['work_date'].' '.$data['clock_in'] : null,
                'clock_out' => $data['clock_out'] ? $data['work_date'].' '.$data['clock_out'] : null,
                'notes'     => $data['notes'] ?? null,
            ]
        );

        return back()->with('success', 'Attendance recorded.');
    }
}
