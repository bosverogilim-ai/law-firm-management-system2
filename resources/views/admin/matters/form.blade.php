@extends('layouts.admin')
@section('title', $matter->exists ? 'Edit Matter' : 'New Matter')
@section('heading', $matter->exists ? 'Edit Matter' : 'New Matter')

@section('content')
<div class="page-head"><h1>{{ $matter->exists ? 'Edit Matter' : 'New Matter' }}</h1>
    <a href="{{ route('admin.matters.index') }}" class="btn btn-light"><i class="ti-arrow-left"></i> Back</a>
</div>
<div class="panel"><div class="panel-body">
<form method="POST" action="{{ $matter->exists ? route('admin.matters.update',$matter) : route('admin.matters.store') }}">
    @csrf @if($matter->exists) @method('PUT') @endif
    <div class="form-row"><label>Title *</label><input type="text" name="title" value="{{ old('title',$matter->title) }}" required></div>
    <div class="form-grid">
        <div class="form-row"><label>Client *</label><select name="client_id" required><option value="">—</option>@foreach($clients as $id=>$n)<option value="{{ $id }}" {{ old('client_id',$matter->client_id)==$id?'selected':'' }}>{{ $n }}</option>@endforeach</select></div>
        <div class="form-row"><label>Practice Area</label><select name="practice_area_id"><option value="">—</option>@foreach($practiceAreas as $id=>$t)<option value="{{ $id }}" {{ old('practice_area_id',$matter->practice_area_id)==$id?'selected':'' }}>{{ $t }}</option>@endforeach</select></div>
        <div class="form-row"><label>Lead Lawyer</label><select name="lead_lawyer_id"><option value="">—</option>@foreach($lawyers as $id=>$n)<option value="{{ $id }}" {{ old('lead_lawyer_id',$matter->lead_lawyer_id)==$id?'selected':'' }}>{{ $n }}</option>@endforeach</select></div>
        <div class="form-row"><label>Branch</label><select name="branch_id"><option value="">—</option>@foreach($branches as $id=>$n)<option value="{{ $id }}" {{ old('branch_id',$matter->branch_id)==$id?'selected':'' }}>{{ $n }}</option>@endforeach</select></div>
        <div class="form-row"><label>Status</label><select name="status">@foreach($statuses as $k=>$v)<option value="{{ $k }}" {{ old('status',$matter->status)===$k?'selected':'' }}>{{ $v }}</option>@endforeach</select></div>
        <div class="form-row"><label>Priority</label><select name="priority">@foreach(['low','medium','high','urgent'] as $p)<option value="{{ $p }}" {{ old('priority',$matter->priority ?? 'medium')===$p?'selected':'' }}>{{ ucfirst($p) }}</option>@endforeach</select></div>
        <div class="form-row"><label>Court</label><input type="text" name="court" value="{{ old('court',$matter->court) }}"></div>
        <div class="form-row"><label>Case Number</label><input type="text" name="case_number" value="{{ old('case_number',$matter->case_number) }}"></div>
        <div class="form-row"><label>Opposing Party</label><input type="text" name="opposing_party" value="{{ old('opposing_party',$matter->opposing_party) }}"></div>
        <div class="form-row"><label>Opposing Counsel</label><input type="text" name="opposing_counsel" value="{{ old('opposing_counsel',$matter->opposing_counsel) }}"></div>
        <div class="form-row"><label>Opened Date</label><input type="date" name="opened_date" value="{{ old('opened_date', optional($matter->opened_date)->format('Y-m-d')) }}"></div>
        <div class="form-row"><label>Estimated Value</label><input type="number" step="0.01" name="estimated_value" value="{{ old('estimated_value',$matter->estimated_value) }}"></div>
    </div>
    <div class="form-row"><label>Description</label><textarea name="description">{{ old('description',$matter->description) }}</textarea></div>
    <button class="btn btn-primary"><i class="ti-check"></i> Save Matter</button>
</form>
</div></div>
@endsection
