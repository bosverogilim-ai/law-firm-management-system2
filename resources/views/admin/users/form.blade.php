@extends('layouts.admin')
@section('title', $user->exists ? 'Edit User' : 'New User')
@section('heading', $user->exists ? 'Edit User' : 'New User')

@section('content')
<div class="page-head"><h1>{{ $user->exists ? 'Edit User' : 'New User' }}</h1>
    <a href="{{ route('admin.users.index') }}" class="btn btn-light"><i class="ti-arrow-left"></i> Back</a>
</div>
<div class="panel"><div class="panel-body">
<form method="POST" action="{{ $user->exists ? route('admin.users.update',$user) : route('admin.users.store') }}">
    @csrf @if($user->exists) @method('PUT') @endif
    <div class="form-grid">
        <div class="form-row"><label>Name *</label><input type="text" name="name" value="{{ old('name',$user->name) }}" required></div>
        <div class="form-row"><label>Email *</label><input type="email" name="email" value="{{ old('email',$user->email) }}" required></div>
        <div class="form-row"><label>Password {{ $user->exists ? '(leave blank to keep)' : '*' }}</label><input type="password" name="password" {{ $user->exists?'':'required' }}></div>
        <div class="form-row"><label>Role *</label><select name="role_id" required><option value="">—</option>@foreach($roles as $id=>$label)<option value="{{ $id }}" {{ old('role_id',$user->role_id)==$id?'selected':'' }}>{{ $label }}</option>@endforeach</select></div>
        <div class="form-row"><label>Branch</label><select name="branch_id"><option value="">—</option>@foreach($branches as $id=>$n)<option value="{{ $id }}" {{ old('branch_id',$user->branch_id)==$id?'selected':'' }}>{{ $n }}</option>@endforeach</select></div>
        <div class="form-row"><label>Position</label><input type="text" name="position" value="{{ old('position',$user->position) }}"></div>
        <div class="form-row"><label>Department</label><input type="text" name="department" value="{{ old('department',$user->department) }}"></div>
        <div class="form-row"><label>Phone</label><input type="text" name="phone" value="{{ old('phone',$user->phone) }}"></div>
    </div>
    <div class="form-row"><label class="check"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" {{ old('is_active',$user->is_active ?? true)?'checked':'' }}> Active account</label></div>
    <button class="btn btn-primary"><i class="ti-check"></i> Save User</button>
</form>
</div></div>
@endsection
