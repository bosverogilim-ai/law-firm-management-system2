@extends('layouts.admin')
@section('title', $campaign->exists ? 'Edit Campaign' : 'New Campaign')
@section('heading', $campaign->exists ? 'Edit Campaign' : 'New Campaign')

@section('content')
<div class="page-head"><h1>{{ $campaign->exists ? 'Edit Campaign' : 'New Campaign' }}</h1>
    <a href="{{ route('admin.campaigns.index') }}" class="btn btn-light"><i class="ti-arrow-left"></i> Back</a>
</div>
<div class="panel"><div class="panel-body">
<form method="POST" action="{{ $campaign->exists ? route('admin.campaigns.update',$campaign) : route('admin.campaigns.store') }}">
    @csrf @if($campaign->exists) @method('PUT') @endif
    <div class="form-grid">
        <div class="form-row"><label>Campaign name *</label><input type="text" name="name" value="{{ old('name',$campaign->name) }}" required></div>
        <div class="form-row"><label>Subject line *</label><input type="text" name="subject" value="{{ old('subject',$campaign->subject) }}" required></div>
    </div>
    <div class="form-row"><label>Email body (HTML allowed) *</label><textarea name="body" style="min-height:220px" required>{{ old('body',$campaign->body) }}</textarea></div>
    <button class="btn btn-primary"><i class="ti-check"></i> Save Draft</button>
</form>
</div></div>
@endsection
