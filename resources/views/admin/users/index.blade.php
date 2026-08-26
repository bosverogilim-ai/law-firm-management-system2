@extends('layouts.admin')
@section('title', 'Users')
@section('heading', 'Users &amp; Roles')

@section('content')
<div class="page-head"><h1>Users &amp; Roles</h1>
    <div class="toolbar">
        <a href="{{ route('admin.users.index') }}" class="btn btn-sm {{ !request('role')?'btn-navy':'btn-light' }}">All</a>
        @foreach($roles as $name=>$label)
            <a href="{{ route('admin.users.index',['role'=>$name]) }}" class="btn btn-sm {{ request('role')===$name?'btn-navy':'btn-light' }}">{{ $label }}</a>
        @endforeach
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary"><i class="ti-plus"></i> New User</a>
    </div>
</div>
<div class="panel">
    <table class="table">
        <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Position</th><th>Branch</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse($users as $user)
            <tr>
                <td><strong>{{ $user->name }}</strong></td>
                <td>{{ $user->email }}</td>
                <td><span class="badge badge-blue">{{ $user->role?->label }}</span></td>
                <td>{{ $user->position ?? '—' }}</td>
                <td>{{ $user->branch?->name ?? '—' }}</td>
                <td><span class="badge badge-{{ $user->is_active?'green':'red' }}">{{ $user->is_active?'Active':'Disabled' }}</span></td>
                <td style="text-align:right;white-space:nowrap">
                    <a href="{{ route('admin.users.edit',$user) }}" class="btn btn-light btn-sm"><i class="ti-pencil"></i></a>
                    <form method="POST" action="{{ route('admin.users.destroy',$user) }}" style="display:inline" onsubmit="return confirm('Delete user?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm"><i class="ti-trash"></i></button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="empty">No users</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $users->links() }}
@endsection
