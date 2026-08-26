@extends('layouts.admin')
@section('title', 'Cases')
@section('heading', 'Cases / Matters')

@section('content')
<div class="page-head"><h1>Cases / Matters</h1>
    <div class="toolbar">
        <form method="get" class="search-box"><input type="text" name="q" value="{{ request('q') }}" placeholder="Search cases..."></form>
        <a href="{{ route('admin.matters.create') }}" class="btn btn-primary"><i class="ti-plus"></i> New Matter</a>
    </div>
</div>
<div class="toolbar" style="margin-bottom:16px">
    <a href="{{ route('admin.matters.index') }}" class="btn btn-sm {{ !request('status')?'btn-navy':'btn-light' }}">All</a>
    @foreach($statuses as $k=>$v)
        <a href="{{ route('admin.matters.index',['status'=>$k]) }}" class="btn btn-sm {{ request('status')===$k?'btn-navy':'btn-light' }}">{{ $v }}</a>
    @endforeach
</div>
<div class="panel">
    <table class="table">
        <thead><tr><th>Ref</th><th>Title</th><th>Client</th><th>Practice Area</th><th>Lead</th><th>Priority</th><th>Status</th></tr></thead>
        <tbody>
        @forelse($matters as $m)
            <tr>
                <td><a href="{{ route('admin.matters.show',$m) }}"><strong>{{ $m->matter_ref }}</strong></a></td>
                <td>{{ Str::limit($m->title,32) }}</td>
                <td>{{ $m->client?->name }}</td>
                <td>{{ $m->practiceArea?->title ?? '—' }}</td>
                <td>{{ $m->leadLawyer?->name ?? '—' }}</td>
                <td><span class="badge badge-{{ in_array($m->priority,['high','urgent'])?'red':'amber' }}">{{ ucfirst($m->priority) }}</span></td>
                <td><span class="badge badge-blue">{{ $statuses[$m->status] ?? Str::headline($m->status) }}</span></td>
            </tr>
        @empty
            <tr><td colspan="7" class="empty"><i class="ti-folder"></i>No matters yet</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $matters->links() }}
@endsection
