<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        return view('admin.roles.index', [
            'roles' => Role::withCount('users', 'permissions')->get(),
        ]);
    }

    public function edit(Role $role)
    {
        return view('admin.roles.edit', [
            'role'        => $role,
            'permissions' => Permission::orderBy('group')->get()->groupBy('group'),
            'assigned'    => $role->permissions()->pluck('permissions.id')->all(),
        ]);
    }

    public function update(Request $request, Role $role)
    {
        if ($role->name === 'super-admin') {
            return back()->with('error', 'Super Admin always has all permissions and cannot be limited.');
        }
        $role->permissions()->sync($request->input('permissions', []));
        return redirect()->route('admin.roles.index')->with('success', "Permissions updated for {$role->label}.");
    }
}
