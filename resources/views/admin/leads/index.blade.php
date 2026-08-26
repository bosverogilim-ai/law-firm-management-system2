@extends('layouts.admin')
@section('title', 'Leads')
@section('heading', 'Lead Management')

@section('content')
<div class="page-head"><h1>Leads &amp; Pipeline</h1>
    <a href="{{ route('admin.leads.create') }}" class="btn btn-primary"><i class="ti-plus"></i> New Lead</a>
</div>

<div class="stat-grid">
    @foreach($statuses as $key => $label)
        <div class="stat-card"><div class="ic" style="background:#3b7ddd"><i class="ti-target"></i></div><div><div class="v">{{ $pipeline[$key] ?? 0 }}</div><div class="l">{{ $label }}</div></div></div>
    @endforeach
</div>

<div class="panel">
    <table class="table">
        <thead><tr><th>Name</th><th>Contact</th><th>Source</th><th>Practice Area</th><th>Value</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse($leads as $lead)
            <tr>
                <td><strong>{{ $lead->name }}</strong>@if($lead->company)<br><small>{{ $lead->company }}</small>@endif</td>
                <td>{{ $lead->email }}<br><small>{{ $lead->phone }}</small></td>
                <td>{{ ucfirst($lead->source ?? '—') }}</td>
                <td>{{ $lead->practiceArea?->title ?? '—' }}</td>
                <td>{{ $lead->value ? '$'.number_format($lead->value) : '—' }}</td>
                <td><span class="badge badge-{{ ['new'=>'blue','contacted'=>'amber','consultation_booked'=>'blue','converted'=>'green','lost'=>'red'][$lead->status] ?? 'gray' }}">{{ $statuses[$lead->status] ?? $lead->status }}</span></td>
                <td style="text-align:right;white-space:nowrap">
                    <a href="{{ route('admin.leads.edit',$lead) }}" class="btn btn-light btn-sm"><i class="ti-pencil"></i></a>
                    <form method="POST" action="{{ route('admin.leads.destroy',$lead) }}" style="display:inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm"><i class="ti-trash"></i></button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="empty"><i class="ti-target"></i>No leads yet</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $leads->links() }}
@endsection
