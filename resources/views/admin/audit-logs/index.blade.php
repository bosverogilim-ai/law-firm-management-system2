@extends('layouts.admin')
@section('title', 'Audit Logs')
@section('heading', 'Audit &amp; Activity Logs')

@section('content')
<div class="grid-2">
    <div class="panel"><div class="panel-head"><h2>Audit Trail</h2></div>
        <table class="table">
            <thead><tr><th>Event</th><th>Record</th><th>User</th><th>When</th></tr></thead>
            <tbody>
            @forelse($audits as $log)
                <tr>
                    <td><span class="badge badge-blue">{{ $log->event }}</span></td>
                    <td>{{ class_basename($log->auditable_type) }} #{{ $log->auditable_id }}</td>
                    <td>{{ $log->user?->name ?? 'System' }}</td>
                    <td>{{ $log->created_at->diffForHumans() }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="empty"><i class="ti-list"></i>No audit records yet. Audit entries are written as records change.</td></tr>
            @endforelse
            </tbody>
        </table>
        {{ $audits->links() }}
    </div>

    <div class="panel"><div class="panel-head"><h2>Recent Activity</h2></div>
        <table class="table">
            <thead><tr><th>Action</th><th>User</th><th>When</th></tr></thead>
            <tbody>
            @forelse($activities as $a)
                <tr><td>{{ $a->description ?? $a->action }}</td><td>{{ $a->user?->name }}</td><td>{{ $a->created_at->diffForHumans() }}</td></tr>
            @empty
                <tr><td colspan="3" class="empty">No activity recorded</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
