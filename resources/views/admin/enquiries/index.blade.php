@extends('layouts.admin')
@section('title', 'Enquiries')
@section('heading', 'Contact Enquiries')

@section('content')
<div class="page-head"><h1>Contact Enquiries</h1>
    <div class="toolbar">
        @foreach(['' => 'All', 'new' => 'New', 'read' => 'Read', 'replied' => 'Replied', 'archived' => 'Archived'] as $k => $v)
            <a href="{{ route('admin.enquiries.index', array_filter(['status'=>$k])) }}" class="btn btn-sm {{ request('status')===$k || (request('status')===null && $k==='') ? 'btn-navy':'btn-light' }}">{{ $v }}</a>
        @endforeach
    </div>
</div>
<div class="panel">
    <table class="table">
        <thead><tr><th>Name</th><th>Email</th><th>Subject</th><th>Received</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse($enquiries as $e)
            <tr>
                <td><a href="{{ route('admin.enquiries.show',$e) }}"><strong>{{ $e->name }}</strong></a></td>
                <td>{{ $e->email }}</td>
                <td>{{ Str::limit($e->subject ?? $e->message, 40) }}</td>
                <td>{{ $e->created_at->format('M d, Y') }}</td>
                <td><span class="badge badge-{{ ['new'=>'blue','read'=>'gray','replied'=>'green','archived'=>'gray'][$e->status] ?? 'gray' }}">{{ ucfirst($e->status) }}</span></td>
                <td style="text-align:right"><a href="{{ route('admin.enquiries.show',$e) }}" class="btn btn-light btn-sm">View</a></td>
            </tr>
        @empty
            <tr><td colspan="6" class="empty"><i class="ti-email"></i>No enquiries</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $enquiries->links() }}
@endsection
