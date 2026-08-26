<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Department;
use Illuminate\Database\Seeder;

class OrganisationSeeder extends Seeder
{
    public function run(): void
    {
        $hq = Branch::updateOrCreate(['name' => 'Head Office'], [
            'code' => 'HQ', 'phone' => '+1 800 555 0100', 'email' => 'info@valourchambers.com',
            'address' => '45 New Avenue, Boston Town', 'city' => 'Boston', 'country' => 'USA',
            'is_head_office' => true, 'is_active' => true,
        ]);

        $branch2 = Branch::updateOrCreate(['name' => 'Downtown Branch'], [
            'code' => 'DT', 'phone' => '+1 800 555 0200', 'email' => 'downtown@valourchambers.com',
            'address' => '12 Liberty Street', 'city' => 'New York', 'country' => 'USA',
            'is_head_office' => false, 'is_active' => true,
        ]);

        foreach (['Litigation', 'Corporate', 'Family Law', 'Administration', 'Finance'] as $dept) {
            Department::updateOrCreate(['name' => $dept, 'branch_id' => $hq->id], []);
        }
    }
}
