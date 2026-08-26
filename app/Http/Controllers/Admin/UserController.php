<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('role', 'branch')->latest();
        if ($r = $request->get('role')) {
            $query->whereHas('role', fn ($q) => $q->where('name', $r));
        }
        return view('admin.users.index', [
            'users' => $query->paginate(15)->withQueryString(),
            'roles' => Role::pluck('label', 'name'),
        ]);
    }

    public function create()
    {
        return view('admin.users.form', $this->formData(new User));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:150',
            'email'     => 'required|email|unique:users,email',
            'password'  => 'required|string|min:6',
            'role_id'   => 'required|exists:roles,id',
            'branch_id' => 'nullable|exists:branches,id',
            'position'  => 'nullable|string|max:150',
            'department'=> 'nullable|string|max:150',
            'phone'     => 'nullable|string|max:50',
            'is_active' => 'nullable|boolean',
        ]);
        $data['password'] = Hash::make($data['password']);
        $data['is_active'] = $request->boolean('is_active');
        User::create($data);
        return redirect()->route('admin.users.index')->with('success', 'User created.');
    }

    public function edit(User $user)
    {
        return view('admin.users.form', $this->formData($user));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:150',
            'email'     => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'password'  => 'nullable|string|min:6',
            'role_id'   => 'required|exists:roles,id',
            'branch_id' => 'nullable|exists:branches,id',
            'position'  => 'nullable|string|max:150',
            'department'=> 'nullable|string|max:150',
            'phone'     => 'nullable|string|max:50',
            'is_active' => 'nullable|boolean',
        ]);
        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }
        $data['is_active'] = $request->boolean('is_active');
        $user->update($data);
        return redirect()->route('admin.users.index')->with('success', 'User updated.');
    }

    public function destroy(User $user)
    {
        if ($user->isSuperAdmin() && User::whereHas('role', fn ($q) => $q->where('name', 'super-admin'))->count() <= 1) {
            return back()->with('error', 'Cannot delete the last super admin.');
        }
        $user->delete();
        return back()->with('success', 'User deleted.');
    }

    protected function formData(User $user): array
    {
        return [
            'user'     => $user,
            'roles'    => Role::pluck('label', 'id'),
            'branches' => Branch::pluck('name', 'id'),
        ];
    }
}
