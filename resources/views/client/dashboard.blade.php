@extends('layouts.client')
@section('title', 'Dashboard')
@section('heading', 'Welcome back, '.explode(' ', auth()->user()->name)[0])

@section('content')
<div class="stat-grid">
    <div class="stat-card"><div class="ic" style="background:#3b7ddd"><i class="ti-folder"></i></div><div><div class="v">{{ $activeCases }}</div><div class="l">Active Cases</div></div></div>
    <div class="stat-card"><div class="ic" style="background:#2e9e6b"><i class="ti-calendar"></i></div><div><div class="v">{{ $appointments->count() }}</div><div class="l">Upcoming Appointments</div></div></div>
    <div class="stat-card"><div class="ic" style="background:#d9534f"><i class="ti-receipt"></i></div><div><div class="v">${{ number_format($outstanding,2) }}</div><div class="l">Outstanding Balance</div></div></div>
    <div class="stat-card"><div class="ic" style="background:#019ba5"><i class="ti-bell"></i></div><div><div class="v">{{ $notifications->count() }}</div><div class="l">Notifications</div></div></div>
</div>

<div class="grid-2">
    <div class="panel"><div class="panel-head"><h2>My Cases</h2><a href="{{ route('client.cases') }}" class="btn btn-light btn-sm">View all</a></div>
        <table class="table"><tbody>
        @forelse($recentCases as $m)
            <tr><td><a href="{{ route('client.cases.show',$m) }}"><strong>{{ $m->title }}</strong></a><br><small>{{ $m->matter_ref }}</small></td><td><span class="badge badge-blue">{{ Str::headline($m->status) }}</span></td></tr>
        @empty<tr><td class="empty">No cases yet</td></tr>@endforelse
        </tbody></table>
    </div>
    <div class="panel"><div class="panel-head"><h2>Upcoming Appointments</h2></div>
        <table class="table"><tbody>
        @forelse($appointments as $a)
            <tr><td>{{ $a->title }}</td><td>{{ $a->starts_at->format('M d, H:i') }}</td></tr>
        @empty<tr><td class="empty">No upcoming appointments</td></tr>@endforelse
        </tbody></table>
    </div>
    <div class="panel"><div class="panel-head"><h2>Recent Invoices</h2><a href="{{ route('client.invoices') }}" class="btn btn-light btn-sm">View all</a></div>
        <table class="table"><tbody>
        @forelse($invoices as $inv)
            <tr><td><a href="{{ route('client.invoices.show',$inv) }}">{{ $inv->invoice_number }}</a></td><td>${{ number_format($inv->total,2) }}</td><td><span class="badge badge-{{ $inv->status==='paid'?'green':'amber' }}">{{ ucfirst($inv->status) }}</span></td></tr>
        @empty<tr><td class="empty">No invoices</td></tr>@endforelse
        </tbody></table>
    </div>
    <div class="panel"><div class="panel-head"><h2>Notifications</h2><a href="{{ route('client.notifications') }}" class="btn btn-light btn-sm">View all</a></div>
        <table class="table"><tbody>
        @forelse($notifications as $n)
            <tr><td><strong>{{ $n->title }}</strong><br><small>{{ $n->body }}</small></td><td><small>{{ $n->created_at->diffForHumans() }}</small></td></tr>
        @empty<tr><td class="empty">No notifications</td></tr>@endforelse
        </tbody></table>
    </div>
</div>
@endsection
