@extends('layouts.admin')
@section('title', $lead->exists ? 'Edit Lead' : 'New Lead')
@section('heading', $lead->exists ? 'Edit Lead' : 'New Lead')

@section('content')
<div class="page-head"><h1>{{ $lead->exists ? 'Edit Lead' : 'New Lead' }}</h1>
    <a href="{{ route('admin.leads.index') }}" class="btn btn-light"><i class="ti-arrow-left"></i> Back</a>
</div>
<div class="panel"><div class="panel-body">
<form method="POST" action="{{ $lead->exists ? route('admin.leads.update',$lead) : route('admin.leads.store') }}">
    @csrf @if($lead->exists) @method('PUT') @endif
    <div class="form-grid">
        <div class="form-row"><label>Name *</label><input type="text" name="name" value="{{ old('name',$lead->name) }}" required></div>
        <div class="form-row"><label>Email</label><input type="email" name="email" value="{{ old('email',$lead->email) }}"></div>
        <div class="form-row"><label>Phone</label><input type="text" name="phone" value="{{ old('phone',$lead->phone) }}"></div>
        <div class="form-row"><label>Company</label><input type="text" name="company" value="{{ old('company',$lead->company) }}"></div>
        <div class="form-row"><label>Source</label><input type="text" name="source" value="{{ old('source',$lead->source) }}" placeholder="website, referral..."></div>
        <div class="form-row"><label>Practice Area</label>
            <select name="practice_area_id"><option value="">—</option>
                @foreach($practiceAreas as $id=>$t)<option value="{{ $id }}" {{ old('practice_area_id',$lead->practice_area_id)==$id?'selected':'' }}>{{ $t }}</option>@endforeach
            </select>
        </div>
        <div class="form-row"><label>Estimated Value</label><input type="number" name="value" value="{{ old('value',$lead->value) }}"></div>
        <div class="form-row"><label>Status</label>
            <select name="status">
                @foreach(['new'=>'New Lead','contacted'=>'Contacted','consultation_booked'=>'Consultation Booked','converted'=>'Converted','lost'=>'Lost'] as $k=>$v)
                    <option value="{{ $k }}" {{ old('status',$lead->status)===$k?'selected':'' }}>{{ $v }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-row"><label>Assigned To</label>
            <select name="assigned_to"><option value="">—</option>
                @foreach($lawyers as $id=>$n)<option value="{{ $id }}" {{ old('assigned_to',$lead->assigned_to)==$id?'selected':'' }}>{{ $n }}</option>@endforeach
            </select>
        </div>
        <div class="form-row"><label>Next Follow-up</label><input type="date" name="next_follow_up_at" value="{{ old('next_follow_up_at', optional($lead->next_follow_up_at)->format('Y-m-d')) }}"></div>
    </div>
    <div class="form-row"><label>Notes</label><textarea name="notes">{{ old('notes',$lead->notes) }}</textarea></div>
    <button class="btn btn-primary"><i class="ti-check"></i> Save Lead</button>
</form>
</div></div>
@endsection
