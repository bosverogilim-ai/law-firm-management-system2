@extends('layouts.admin')
@section('title', 'Conflict Check')
@section('heading', 'Conflict Check System')

@section('content')
<div class="panel"><div class="panel-body">
    <p style="color:#8a91a5;margin-top:0">Search existing clients, opposing parties, matters and leads by name, company, email or phone before accepting a new client or matter.</p>
    <form method="get" action="{{ route('admin.conflict-checks.search') }}" style="display:flex;gap:10px">
        <input type="text" name="term" value="{{ $term }}" placeholder="Name, company, email or phone..." style="flex:1;padding:11px 14px;border:1px solid #e6e9f0;border-radius:7px">
        <button class="btn btn-primary"><i class="ti-search"></i> Run Check</button>
    </form>
</div></div>

@isset($results)
    @if($found > 0)
        <div class="alert alert-error"><i class="ti-alert"></i> <strong>Potential conflict found</strong> — {{ $found }} matching record(s) for "{{ $term }}". Review before proceeding.</div>
    @else
        <div class="alert alert-success"><i class="ti-check"></i> <strong>Cleared</strong> — no matching records found for "{{ $term }}".</div>
    @endif

    <div class="panel"><div class="panel-head"><h2>Matching Clients ({{ $results['clients']->count() }})</h2></div>
        <table class="table"><thead><tr><th>Ref</th><th>Name</th><th>Email</th><th>Phone</th></tr></thead><tbody>
        @forelse($results['clients'] as $c)
            <tr><td>{{ $c->client_ref }}</td><td><a href="{{ route('admin.clients.show',$c) }}">{{ $c->name }}</a></td><td>{{ $c->email }}</td><td>{{ $c->phone }}</td></tr>
        @empty<tr><td colspan="4" class="empty">No matching clients</td></tr>@endforelse
        </tbody></table>
    </div>

    <div class="panel"><div class="panel-head"><h2>Matching Matters / Opposing Parties ({{ $results['matters']->count() }})</h2></div>
        <table class="table"><thead><tr><th>Ref</th><th>Matter</th><th>Client</th><th>Opposing Party</th></tr></thead><tbody>
        @forelse($results['matters'] as $m)
            <tr><td><a href="{{ route('admin.matters.show',$m) }}">{{ $m->matter_ref }}</a></td><td>{{ $m->title }}</td><td>{{ $m->client?->name }}</td><td>{{ $m->opposing_party }}</td></tr>
        @empty<tr><td colspan="4" class="empty">No matching matters</td></tr>@endforelse
        </tbody></table>
    </div>

    <div class="panel"><div class="panel-head"><h2>Matching Leads ({{ $results['leads']->count() }})</h2></div>
        <table class="table"><thead><tr><th>Name</th><th>Company</th><th>Email</th><th>Phone</th></tr></thead><tbody>
        @forelse($results['leads'] as $l)
            <tr><td>{{ $l->name }}</td><td>{{ $l->company }}</td><td>{{ $l->email }}</td><td>{{ $l->phone }}</td></tr>
        @empty<tr><td colspan="4" class="empty">No matching leads</td></tr>@endforelse
        </tbody></table>
    </div>
@endisset

<div class="panel"><div class="panel-head"><h2>Recent Conflict Checks</h2></div>
    <table class="table"><thead><tr><th>Search Term</th><th>By</th><th>Result</th><th>When</th></tr></thead><tbody>
    @forelse($recent as $check)
        <tr>
            <td>{{ $check->search_term }}</td>
            <td>{{ $check->checkedBy?->name }}</td>
            <td><span class="badge badge-{{ $check->conflict_found?'red':'green' }}">{{ $check->conflict_found?'Conflict':'Cleared' }}</span></td>
            <td>{{ $check->created_at->diffForHumans() }}</td>
        </tr>
    @empty<tr><td colspan="4" class="empty">No checks run yet</td></tr>@endforelse
    </tbody></table>
</div>
@endsection
