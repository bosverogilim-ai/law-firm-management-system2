@extends('layouts.admin')
@section('title', 'Clients')
@section('heading', 'Clients')

@section('content')
<div class="page-head"><h1>Clients</h1>
    <div class="toolbar">
        <form method="get" class="search-box"><input type="text" name="q" value="{{ request('q') }}" placeholder="Search clients..."></form>
        <a href="{{ route('admin.clients.create') }}" class="btn btn-primary"><i class="ti-plus"></i> New Client</a>
    </div>
</div>
<div class="panel">
    <table class="table">
        <thead><tr><th>Ref</th><th>Name</th><th>Type</th><th>Contact</th><th>Cases</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse($clients as $c)
            <tr>
                <td>{{ $c->client_ref }}</td>
                <td><a href="{{ route('admin.clients.show',$c) }}"><strong>{{ $c->name }}</strong></a></td>
                <td>{{ ucfirst($c->type) }}</td>
                <td>{{ $c->email }}<br><small>{{ $c->phone }}</small></td>
                <td>{{ $c->matters_count }}</td>
                <td><span class="badge badge-{{ $c->status==='active'?'green':'gray' }}">{{ ucfirst($c->status) }}</span></td>
                <td style="text-align:right;white-space:nowrap">
                    <a href="{{ route('admin.clients.show',$c) }}" class="btn btn-light btn-sm">View</a>
                    <a href="{{ route('admin.clients.edit',$c) }}" class="btn btn-light btn-sm"><i class="ti-pencil"></i></a>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="empty"><i class="ti-users"></i>No clients yet</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $clients->links() }}
@endsection
