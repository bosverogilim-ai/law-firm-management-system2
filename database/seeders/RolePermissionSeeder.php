<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            'super-admin' => 'Super Admin',
            'admin'       => 'Administrator',
            'lawyer'      => 'Lawyer / Attorney',
            'staff'       => 'Staff',
            'client'      => 'Client',
        ];
        foreach ($roles as $name => $label) {
            Role::updateOrCreate(['name' => $name], ['label' => $label, 'is_system' => true]);
        }

        // Permission groups -> actions
        $groups = [
            'content'      => ['practice-areas', 'attorneys', 'case-studies', 'testimonials', 'faqs', 'blog', 'resources', 'pages', 'settings'],
            'crm'          => ['leads', 'enquiries', 'consultations', 'newsletter'],
            'cases'        => ['cases', 'documents', 'appointments', 'court-dates'],
            'finance'      => ['invoices', 'payments', 'expenses', 'reports'],
            'team'         => ['tasks', 'clients'],
            'hr'           => ['hr'],
            'enterprise'   => ['users', 'roles', 'branches', 'audit-logs', 'conflict-checks'],
        ];

        $all = [];
        foreach ($groups as $group => $modules) {
            foreach ($modules as $module) {
                foreach (['view', 'manage'] as $action) {
                    $name = "{$module}.{$action}";
                    Permission::updateOrCreate(['name' => $name], [
                        'label' => ucfirst($action) . ' ' . ucwords(str_replace('-', ' ', $module)),
                        'group' => $group,
                    ]);
                    $all[] = $name;
                }
            }
        }

        // Assign permissions to roles
        $superAdmin = Role::where('name', 'super-admin')->first();
        $superAdmin->permissions()->sync(Permission::pluck('id'));

        $admin = Role::where('name', 'admin')->first();
        // Admin: everything except enterprise role/user management deletion (keep view+manage of most)
        $adminPerms = Permission::whereNotIn('name', ['roles.manage', 'users.manage'])->pluck('id');
        $admin->permissions()->sync($adminPerms);

        $lawyer = Role::where('name', 'lawyer')->first();
        $lawyer->permissions()->sync(
            Permission::whereIn('name', [
                'cases.view', 'cases.manage', 'documents.view', 'documents.manage',
                'appointments.view', 'appointments.manage', 'court-dates.view', 'court-dates.manage',
                'tasks.view', 'tasks.manage', 'clients.view', 'invoices.view',
            ])->pluck('id')
        );

        $staff = Role::where('name', 'staff')->first();
        $staff->permissions()->sync(
            Permission::whereIn('name', [
                'tasks.view', 'tasks.manage', 'documents.view',
                'appointments.view', 'clients.view',
            ])->pluck('id')
        );

        // client: no admin permissions (portal handled separately)
        Role::where('name', 'client')->first()->permissions()->sync([]);
    }
}
