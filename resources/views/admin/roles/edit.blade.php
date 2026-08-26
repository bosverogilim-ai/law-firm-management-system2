@extends('layouts.admin')
@section('title', 'Edit Role')
@section('heading', 'Edit Permissions — '.$role->label)

@section('content')
<div class="page-head"><h1>{{ $role->label }} Permissions</h1>
    <a href="{{ route('admin.roles.index') }}" class="btn btn-light"><i class="ti-arrow-left"></i> Back</a>
</div>

@if($role->name==='super-admin')
    <div class="alert alert-success">Super Admin always has full access to every module — its permissions cannot be limited.</div>
@else
<form method="POST" action="{{ route('admin.roles.update',$role) }}">
    @csrf @method('PUT')
    @foreach($permissions as $group => $perms)
        <div class="panel">
            <div class="panel-head"><h2 style="text-transform:capitalize">{{ $group ?: 'General' }}</h2>
                <label class="check" style="font-size:12px"><input type="checkbox" onclick="document.querySelectorAll('.grp-{{ $loop->index }}').forEach(c=>c.checked=this.checked)"> Toggle all</label>
            </div>
            <div class="panel-body">
                <div class="form-grid">
                    @foreach($perms as $perm)
                        <label class="check" style="margin-bottom:10px">
                            <input type="checkbox" class="grp-{{ $loop->parent->index }}" name="permissions[]" value="{{ $perm->id }}" {{ in_array($perm->id,$assigned)?'checked':'' }}>
                            {{ $perm->label }}
                        </label>
                    @endforeach
                </div>
            </div>
        </div>
    @endforeach
    <button class="btn btn-primary"><i class="ti-check"></i> Save Permissions</button>
</form>
@endif
@endsection
