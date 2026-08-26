@extends('layouts.admin')
@section('title', $client->name)
@section('heading', 'Client Profile')

@section('content')
<div class="page-head"><h1>{{ $client->name }} <small style="color:#8a91a5;font-size:14px">{{ $client->client_ref }}</small></h1>
    <div class="toolbar">
        <a href="{{ route('admin.clients.edit',$client) }}" class="btn btn-light"><i class="ti-pencil"></i> Edit</a>
        <a href="{{ route('admin.matters.create') }}" class="btn btn-primary"><i class="ti-plus"></i> New Matter</a>
    </div>
</div>
<div class="grid-2">
    <div class="panel"><div class="panel-head"><h2>Details</h2></div><div class="panel-body">
        <p><strong>Type:</strong> {{ ucfirst($client->type) }}</p>
        <p><strong>Email:</strong> {{ $client->email ?? '—' }}</p>
        <p><strong>Phone:</strong> {{ $client->phone ?? '—' }}</p>
        <p><strong>Address:</strong> {{ $client->address ?? '—' }}, {{ $client->city }} {{ $client->country }}</p>
        <p><strong>Portal access:</strong> {{ $client->user_id ? 'Enabled' : 'Not linked' }}</p>
    </div></div>
    <div class="panel"><div class="panel-head"><h2>Matters ({{ $client->matters->count() }})</h2></div>
        <table class="table"><tbody>
        @forelse($client->matters as $m)
            <tr><td><a href="{{ route('admin.matters.show',$m) }}">{{ $m->matter_ref }}</a><br><small>{{ $m->title }}</small></td><td><span class="badge badge-blue">{{ Str::headline($m->status) }}</span></td></tr>
        @empty<tr><td class="empty">No matters</td></tr>@endforelse
        </tbody></table>
    </div>
    <div class="panel"><div class="panel-head"><h2>Invoices</h2></div>
        <table class="table"><tbody>
        @forelse($client->invoices as $inv)
            <tr><td><a href="{{ route('admin.invoices.show',$inv) }}">{{ $inv->invoice_number }}</a></td><td>${{ number_format($inv->total,2) }}</td><td><span class="badge badge-{{ $inv->status==='paid'?'green':'amber' }}">{{ ucfirst($inv->status) }}</span></td></tr>
        @empty<tr><td class="empty">No invoices</td></tr>@endforelse
        </tbody></table>
    </div>
    <div class="panel"><div class="panel-head"><h2>Appointments</h2></div>
        <table class="table"><tbody>
        @forelse($client->appointments as $a)
            <tr><td>{{ $a->title }}</td><td>{{ $a->starts_at->format('M d, H:i') }}</td></tr>
        @empty<tr><td class="empty">No appointments</td></tr>@endforelse
        </tbody></table>
    </div>
</div>
@endsection
