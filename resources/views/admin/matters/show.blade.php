@extends('layouts.admin')
@section('title', $matter->matter_ref)
@section('heading', 'Case File')

@section('content')
<div class="page-head"><h1>{{ $matter->title }} <small style="color:#8a91a5;font-size:14px">{{ $matter->matter_ref }}</small></h1>
    <div class="toolbar">
        <span class="badge badge-blue">{{ Str::headline($matter->status) }}</span>
        <a href="{{ route('admin.matters.edit',$matter) }}" class="btn btn-light"><i class="ti-pencil"></i> Edit</a>
    </div>
</div>
<div class="grid-2">
    <div class="panel"><div class="panel-head"><h2>Overview</h2></div><div class="panel-body">
        <p><strong>Client:</strong> {{ $matter->client?->name }}</p>
        <p><strong>Practice Area:</strong> {{ $matter->practiceArea?->title ?? '—' }}</p>
        <p><strong>Lead Lawyer:</strong> {{ $matter->leadLawyer?->name ?? '—' }}</p>
        <p><strong>Court:</strong> {{ $matter->court ?? '—' }} ({{ $matter->case_number ?? 'n/a' }})</p>
        <p><strong>Opposing Party:</strong> {{ $matter->opposing_party ?? '—' }}</p>
        <p><strong>Priority:</strong> {{ ucfirst($matter->priority) }}</p>
        <p><strong>Opened:</strong> {{ optional($matter->opened_date)->format('M d, Y') }}</p>
        <p style="margin-top:12px">{{ $matter->description }}</p>
    </div></div>

    <div class="panel"><div class="panel-head"><h2>Team</h2></div><div class="panel-body">
        @forelse($matter->team as $member)
            <p><strong>{{ $member->name }}</strong> — {{ $member->pivot->role_on_matter ?? $member->position }}</p>
        @empty <p class="empty">No team members assigned</p>@endforelse
    </div></div>

    <div class="panel"><div class="panel-head"><h2>Court Dates</h2></div>
        <table class="table"><tbody>
        @forelse($matter->courtDates as $cd)
            <tr><td><strong>{{ $cd->title }}</strong><br><small>{{ $cd->court }}</small></td><td>{{ $cd->hearing_at->format('M d, Y H:i') }}</td><td><span class="badge badge-amber">{{ ucfirst($cd->status) }}</span></td></tr>
        @empty<tr><td class="empty">No court dates</td></tr>@endforelse
        </tbody></table>
    </div>

    <div class="panel"><div class="panel-head"><h2>Deadlines</h2></div>
        <table class="table"><tbody>
        @forelse($matter->deadlines as $d)
            <tr><td>{{ $d->title }}</td><td>{{ $d->due_at->format('M d, Y') }}</td><td><span class="badge badge-{{ $d->completed?'green':'red' }}">{{ $d->completed?'Done':'Pending' }}</span></td></tr>
        @empty<tr><td class="empty">No deadlines</td></tr>@endforelse
        </tbody></table>
    </div>

    <div class="panel"><div class="panel-head"><h2>Tasks</h2></div>
        <table class="table"><tbody>
        @forelse($matter->tasks as $t)
            <tr><td>{{ $t->title }}</td><td>{{ $t->assignee?->name }}</td><td><span class="badge badge-{{ $t->status==='completed'?'green':'amber' }}">{{ Str::headline($t->status) }}</span></td></tr>
        @empty<tr><td class="empty">No tasks</td></tr>@endforelse
        </tbody></table>
    </div>

    <div class="panel"><div class="panel-head"><h2>Documents</h2></div>
        <table class="table"><tbody>
        @forelse($matter->documents as $doc)
            <tr><td><i class="ti-file"></i> {{ $doc->title }}</td><td>{{ ucfirst($doc->category) }}</td></tr>
        @empty<tr><td class="empty">No documents</td></tr>@endforelse
        </tbody></table>
    </div>
</div>

<div class="panel"><div class="panel-head"><h2>Case Notes</h2></div><div class="panel-body">
    <form method="POST" action="{{ route('admin.matters.notes.store',$matter) }}" style="margin-bottom:18px">
        @csrf
        <div class="form-row"><textarea name="body" placeholder="Add a case note..." required></textarea></div>
        <label class="check"><input type="checkbox" name="is_private" value="1" checked> Private (hidden from client portal)</label>
        <div style="margin-top:10px"><button class="btn btn-primary btn-sm">Add Note</button></div>
    </form>
    @forelse($matter->notes as $note)
        <div style="border-left:3px solid #019ba5;padding:8px 14px;margin-bottom:12px;background:#fafbfd">
            <div style="font-size:12px;color:#8a91a5">{{ $note->user?->name }} · {{ $note->created_at->format('M d, Y H:i') }} {!! $note->is_private?'<span class="badge badge-gray">Private</span>':'<span class="badge badge-green">Visible to client</span>' !!}</div>
            <div>{{ $note->body }}</div>
        </div>
    @empty <p class="empty">No notes yet</p>@endforelse
</div></div>
@endsection
