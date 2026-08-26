<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $roles = Role::pluck('id', 'name');
        $hq = Branch::where('is_head_office', true)->first();

        $users = [
            ['Super Admin',     'admin@valourchambers.com',   'super-admin', 'Managing Partner'],
            ['Site Admin',      'manager@valourchambers.com', 'admin',       'Operations Manager'],
            ['James Valour',    'lawyer@valourchambers.com',  'lawyer',      'Senior Partner'],
            ['Sarah Whitfield', 'staff@valourchambers.com',   'staff',       'Legal Assistant'],
            ['John Client',     'client@valourchambers.com',  'client',      null],
        ];

        foreach ($users as [$name, $email, $role, $position]) {
            User::updateOrCreate(['email' => $email], [
                'name' => $name,
                'password' => Hash::make('password'),
                'role_id' => $roles[$role] ?? null,
                'branch_id' => $role === 'client' ? null : $hq?->id,
                'position' => $position,
                'department' => $role === 'lawyer' ? 'Litigation' : ($role === 'staff' ? 'Administration' : null),
                'is_active' => true,
                'email_verified_at' => now(),
            ]);
        }

        // A couple more attorneys for the team page
        foreach ([
            ['Olivia Bennett', 'olivia@valourchambers.com', 'Associate Attorney'],
            ['Daniel Cole',    'daniel@valourchambers.com', 'Partner'],
        ] as [$name, $email, $position]) {
            User::updateOrCreate(['email' => $email], [
                'name' => $name,
                'password' => Hash::make('password'),
                'role_id' => $roles['lawyer'] ?? null,
                'branch_id' => $hq?->id,
                'position' => $position,
                'is_active' => true,
                'email_verified_at' => now(),
            ]);
        }
    }
}
