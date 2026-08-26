@extends('layouts.admin')
@section('title', 'Roles & Permissions')
@section('heading', 'Roles &amp; Permissions')

@section('content')
<div class="page-head"><h1>Roles &amp; Permissions</h1></div>
<div class="panel">
    <table class="table">
        <thead><tr><th>Role</th><th>Users</th><th>Permissions</th><th></th></tr></thead>
        <tbody>
        @foreach($roles as $role)
            <tr>
                <td><strong>{{ $role->label }}</strong><br><small>{{ $role->name }}</small></td>
                <td>{{ $role->users_count }}</td>
                <td>{{ $role->name==='super-admin' ? 'All (full access)' : $role->permissions_count }}</td>
                <td style="text-align:right"><a href="{{ route('admin.roles.edit',$role) }}" class="btn btn-light btn-sm"><i class="ti-pencil"></i> Edit Permissions</a></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
