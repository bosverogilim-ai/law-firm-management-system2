@extends('layouts.admin')
@section('title', 'Dashboard')
@section('heading', 'Management Dashboard')

@section('content')
@php
    $money = fn($v) => '$' . number_format((float)$v, 0);
@endphp

<div class="stat-grid">
    <div class="stat-card"><div class="ic" style="background:#3b7ddd"><i class="ti-folder"></i></div><div><div class="v">{{ $stats['active_cases'] }}</div><div class="l">Active Cases</div></div></div>
    <div class="stat-card"><div class="ic" style="background:#2e9e6b"><i class="ti-users"></i></div><div><div class="v">{{ $stats['total_clients'] }}</div><div class="l">Total Clients ({{ $stats['new_clients'] }} new)</div></div></div>
    <div class="stat-card"><div class="ic" style="background:#019ba5"><i class="ti-wallet"></i></div><div><div class="v">{{ $money($stats['revenue']) }}</div><div class="l">Revenue Collected</div></div></div>
    <div class="stat-card"><div class="ic" style="background:#d9534f"><i class="ti-receipt"></i></div><div><div class="v">{{ $money($stats['outstanding']) }}</div><div class="l">Outstanding</div></div></div>
    <div class="stat-card"><div class="ic" style="background:#7e57c2"><i class="ti-calendar"></i></div><div><div class="v">{{ $stats['pending_consults'] }}</div><div class="l">Pending Consultations</div></div></div>
    <div class="stat-card"><div class="ic" style="background:#e0a800"><i class="ti-email"></i></div><div><div class="v">{{ $stats['new_enquiries'] }}</div><div class="l">New Enquiries</div></div></div>
    <div class="stat-card"><div class="ic" style="background:#16a2b8"><i class="ti-target"></i></div><div><div class="v">{{ $stats['open_leads'] }}</div><div class="l">Open Leads</div></div></div>
    <div class="stat-card"><div class="ic" style="background:#546e7a"><i class="ti-check-box"></i></div><div><div class="v">{{ $stats['open_tasks'] }}</div><div class="l">Open Tasks</div></div></div>
</div>

<div class="grid-2">
    <div class="panel">
        <div class="panel-head"><h2>Upcoming Deadlines</h2><a href="{{ route('admin.matters.index') }}" class="btn btn-light btn-sm">All Cases</a></div>
        <table class="table">
            <thead><tr><th>Title</th><th>Case</th><th>Due</th><th>Priority</th></tr></thead>
            <tbody>
            @forelse($upcomingDeadlines as $d)
                <tr>
                    <td>{{ $d->title }}</td>
                    <td>{{ $d->matter?->matter_ref }}</td>
                    <td>{{ $d->due_at->format('M d, Y') }}</td>
                    <td><span class="badge badge-{{ $d->priority==='high'?'red':'amber' }}">{{ ucfirst($d->priority) }}</span></td>
                </tr>
            @empty
                <tr><td colspan="4" class="empty">No upcoming deadlines</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="panel">
        <div class="panel-head"><h2>Today's Appointments</h2></div>
        <table class="table">
            <thead><tr><th>Time</th><th>Title</th><th>Client</th></tr></thead>
            <tbody>
            @forelse($todayAppointments as $a)
                <tr><td>{{ $a->starts_at->format('H:i') }}</td><td>{{ $a->title }}</td><td>{{ $a->client?->name }}</td></tr>
            @empty
                <tr><td colspan="3" class="empty">No appointments today</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="panel">
        <div class="panel-head"><h2>Pending Consultations</h2><a href="{{ route('admin.consultations.index') }}" class="btn btn-light btn-sm">View all</a></div>
        <table class="table">
            <thead><tr><th>Name</th><th>Area</th><th>Preferred</th></tr></thead>
            <tbody>
            @forelse($pendingConsults as $c)
                <tr><td>{{ $c->name }}</td><td>{{ $c->practiceArea?->title ?? '—' }}</td><td>{{ optional($c->preferred_date)->format('M d') ?? '—' }}</td></tr>
            @empty
                <tr><td colspan="3" class="empty">No pending consultations</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="panel">
        <div class="panel-head"><h2>Recent Enquiries</h2><a href="{{ route('admin.enquiries.index') }}" class="btn btn-light btn-sm">View all</a></div>
        <table class="table">
            <thead><tr><th>Name</th><th>Subject</th><th>Status</th></tr></thead>
            <tbody>
            @forelse($recentEnquiries as $e)
                <tr><td><a href="{{ route('admin.enquiries.show',$e) }}">{{ $e->name }}</a></td><td>{{ Str::limit($e->subject ?? $e->message, 28) }}</td><td><span class="badge badge-{{ $e->status==='new'?'blue':'gray' }}">{{ ucfirst($e->status) }}</span></td></tr>
            @empty
                <tr><td colspan="3" class="empty">No enquiries</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="panel">
        <div class="panel-head"><h2>Recent Payments</h2></div>
        <table class="table">
            <thead><tr><th>Ref</th><th>Client</th><th>Amount</th><th>Date</th></tr></thead>
            <tbody>
            @forelse($recentPayments as $p)
                <tr><td>{{ $p->payment_ref }}</td><td>{{ $p->client?->name }}</td><td>{{ $money($p->amount) }}</td><td>{{ $p->paid_on->format('M d') }}</td></tr>
            @empty
                <tr><td colspan="4" class="empty">No payments yet</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="panel">
        <div class="panel-head"><h2>Recent Matters</h2><a href="{{ route('admin.matters.index') }}" class="btn btn-light btn-sm">View all</a></div>
        <table class="table">
            <thead><tr><th>Ref</th><th>Title</th><th>Status</th></tr></thead>
            <tbody>
            @forelse($recentMatters as $m)
                <tr><td><a href="{{ route('admin.matters.show',$m) }}">{{ $m->matter_ref }}</a></td><td>{{ Str::limit($m->title,26) }}</td><td><span class="badge badge-blue">{{ Str::headline($m->status) }}</span></td></tr>
            @empty
                <tr><td colspan="3" class="empty">No matters</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
