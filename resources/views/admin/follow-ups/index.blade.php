@extends('layouts.admin')
@section('title', 'Follow-ups')
@section('heading', 'Follow-up Reminders')

@section('content')
<div class="page-head"><h1>Follow-up Reminders</h1></div>

<div class="panel"><div class="panel-head"><h2 style="color:#d9534f">Due / Overdue ({{ $due->count() }})</h2></div>
    <table class="table">
        <thead><tr><th>Lead</th><th>Assigned</th><th>Due</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
        @forelse($due as $lead)
            <tr>
                <td><strong>{{ $lead->name }}</strong><br><small>{{ $lead->email }}</small></td>
                <td>{{ $lead->assignedTo?->name ?? '—' }}</td>
                <td style="color:#d9534f">{{ $lead->next_follow_up_at->format('M d, Y') }}</td>
                <td><span class="badge badge-amber">{{ Str::headline($lead->status) }}</span></td>
                <td>
                    <form method="POST" action="{{ route('admin.follow-ups.complete',$lead) }}" style="display:flex;gap:6px">
                        @csrf @method('PUT')
                        <input type="date" name="next_follow_up_at" style="padding:5px;border:1px solid #e6e9f0;border-radius:6px" title="Reschedule">
                        <button class="btn btn-light btn-sm" name="status" value="contacted">Mark Contacted</button>
                        <button class="btn btn-primary btn-sm" name="status" value="converted">Convert</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="empty"><i class="ti-check"></i>No follow-ups due. Great work!</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="panel"><div class="panel-head"><h2>Upcoming ({{ $upcoming->count() }})</h2></div>
    <table class="table">
        <thead><tr><th>Lead</th><th>Assigned</th><th>Due</th><th>Status</th></tr></thead>
        <tbody>
        @forelse($upcoming as $lead)
            <tr><td>{{ $lead->name }}</td><td>{{ $lead->assignedTo?->name ?? '—' }}</td><td>{{ $lead->next_follow_up_at->format('M d, Y') }}</td><td><span class="badge badge-blue">{{ Str::headline($lead->status) }}</span></td></tr>
        @empty
            <tr><td colspan="4" class="empty">No upcoming follow-ups</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
