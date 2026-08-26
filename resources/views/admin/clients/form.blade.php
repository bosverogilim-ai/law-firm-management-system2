@extends('layouts.admin')
@section('title', $client->exists ? 'Edit Client' : 'New Client')
@section('heading', $client->exists ? 'Edit Client' : 'New Client')

@section('content')
<div class="page-head"><h1>{{ $client->exists ? 'Edit Client' : 'New Client' }}</h1>
    <a href="{{ route('admin.clients.index') }}" class="btn btn-light"><i class="ti-arrow-left"></i> Back</a>
</div>
<div class="panel"><div class="panel-body">
<form method="POST" action="{{ $client->exists ? route('admin.clients.update',$client) : route('admin.clients.store') }}">
    @csrf @if($client->exists) @method('PUT') @endif
    <div class="form-grid">
        <div class="form-row"><label>Type</label><select name="type"><option value="individual" {{ $client->type==='individual'?'selected':'' }}>Individual</option><option value="company" {{ $client->type==='company'?'selected':'' }}>Company</option></select></div>
        <div class="form-row"><label>Name *</label><input type="text" name="name" value="{{ old('name',$client->name) }}" required></div>
        <div class="form-row"><label>Company Name</label><input type="text" name="company_name" value="{{ old('company_name',$client->company_name) }}"></div>
        <div class="form-row"><label>Email</label><input type="email" name="email" value="{{ old('email',$client->email) }}"></div>
        <div class="form-row"><label>Phone</label><input type="text" name="phone" value="{{ old('phone',$client->phone) }}"></div>
        <div class="form-row"><label>ID Number</label><input type="text" name="id_number" value="{{ old('id_number',$client->id_number) }}"></div>
        <div class="form-row"><label>City</label><input type="text" name="city" value="{{ old('city',$client->city) }}"></div>
        <div class="form-row"><label>Country</label><input type="text" name="country" value="{{ old('country',$client->country) }}"></div>
        <div class="form-row"><label>Branch</label><select name="branch_id"><option value="">—</option>@foreach($branches as $id=>$n)<option value="{{ $id }}" {{ $client->branch_id==$id?'selected':'' }}>{{ $n }}</option>@endforeach</select></div>
        <div class="form-row"><label>Status</label><input type="text" name="status" value="{{ old('status',$client->status ?? 'active') }}"></div>
    </div>
    <div class="form-row"><label>Address</label><textarea name="address">{{ old('address',$client->address) }}</textarea></div>
    <div class="form-row"><label>Notes</label><textarea name="notes">{{ old('notes',$client->notes) }}</textarea></div>
    @if(!$client->exists)
        <div class="form-row"><label class="check"><input type="checkbox" name="create_login" value="1"> Create a client portal login (email required)</label>
            <div class="help">Leave blank and a strong password is generated and shown once after saving.</div>
            <input type="text" name="password" placeholder="Portal password (optional — min 8 characters)" style="margin-top:8px">
        </div>
    @endif
    <button class="btn btn-primary"><i class="ti-check"></i> Save Client</button>
</form>
</div></div>
@endsection
