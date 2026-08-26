<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Client;
use App\Models\ConsultationBooking;
use App\Models\ContactEnquiry;
use App\Models\Deadline;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Matter;
use App\Models\Payment;
use App\Models\Task;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'active_cases'    => Matter::whereNotIn('status', ['closed', 'settled'])->count(),
            'total_clients'   => Client::count(),
            'new_clients'     => Client::where('created_at', '>=', now()->subDays(30))->count(),
            'revenue'         => Payment::sum('amount'),
            'outstanding'     => Invoice::sum('total') - Invoice::sum('amount_paid'),
            'pending_consults'=> ConsultationBooking::where('status', 'pending')->count(),
            'new_enquiries'   => ContactEnquiry::where('status', 'new')->count(),
            'open_leads'      => Lead::whereNotIn('status', ['converted', 'lost'])->count(),
            'open_tasks'      => Task::where('status', '!=', 'completed')->count(),
        ];

        return view('admin.dashboard', [
            'stats'             => $stats,
            'upcomingDeadlines' => Deadline::with('matter')->where('completed', false)->where('due_at', '>=', now())->orderBy('due_at')->take(6)->get(),
            'todayAppointments' => Appointment::with('client')->whereDate('starts_at', Carbon::today())->orderBy('starts_at')->get(),
            'recentEnquiries'   => ContactEnquiry::latest()->take(5)->get(),
            'recentPayments'    => Payment::with('client')->latest()->take(5)->get(),
            'pendingConsults'   => ConsultationBooking::with('practiceArea')->where('status', 'pending')->latest()->take(5)->get(),
            'recentMatters'     => Matter::with('client')->latest()->take(5)->get(),
        ]);
    }
}
