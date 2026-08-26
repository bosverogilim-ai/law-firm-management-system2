@extends('layouts.admin')
@section('title', 'Enquiry')
@section('heading', 'Enquiry Detail')

@section('content')
<div class="page-head"><h1>{{ $enquiry->subject ?: 'Enquiry' }}</h1>
    <a href="{{ route('admin.enquiries.index') }}" class="btn btn-light"><i class="ti-arrow-left"></i> Back</a>
</div>
<div class="grid-2">
    <div class="panel">
        <div class="panel-head"><h2>Message</h2></div>
        <div class="panel-body">
            <p style="white-space:pre-line">{{ $enquiry->message }}</p>
        </div>
    </div>
    <div>
        <div class="panel">
            <div class="panel-head"><h2>Sender</h2></div>
            <div class="panel-body">
                <p><strong>Name:</strong> {{ $enquiry->name }}</p>
                <p><strong>Email:</strong> <a href="mailto:{{ $enquiry->email }}">{{ $enquiry->email }}</a></p>
                <p><strong>Phone:</strong> {{ $enquiry->phone ?? '—' }}</p>
                <p><strong>Received:</strong> {{ $enquiry->created_at->format('M d, Y H:i') }}</p>
            </div>
        </div>
        <div class="panel">
            <div class="panel-head"><h2>Update Status</h2></div>
            <div class="panel-body">
                <form method="POST" action="{{ route('admin.enquiries.update',$enquiry) }}">
                    @csrf @method('PUT')
                    <div class="form-row">
                        <select name="status">
                            @foreach(['new','read','replied','archived'] as $s)
                                <option value="{{ $s }}" {{ $enquiry->status===$s?'selected':'' }}>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="btn btn-primary">Update</button>
                    <a href="mailto:{{ $enquiry->email }}" class="btn btn-navy">Reply by Email</a>
                </form>
                <form method="POST" action="{{ route('admin.enquiries.destroy',$enquiry) }}" style="margin-top:14px" onsubmit="return confirm('Delete this enquiry?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete Enquiry</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
