<?php

namespace App\Http\Controllers\Admin;

use App\Models\Branch;

class BranchController extends CrudController
{
    protected string $model = Branch::class;
    protected string $route = 'branches';
    protected string $singular = 'Branch';
    protected string $plural = 'Branches';

    protected function columns(): array
    {
        return [
            ['field' => 'name', 'label' => 'Name'],
            ['field' => 'code', 'label' => 'Code'],
            ['field' => 'city', 'label' => 'City'],
            ['field' => 'phone', 'label' => 'Phone'],
            ['field' => 'is_head_office', 'label' => 'HQ', 'type' => 'bool'],
            ['field' => 'is_active', 'label' => 'Active', 'type' => 'bool'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Branch name', 'type' => 'text', 'rules' => 'required|string|max:150'],
            ['name' => 'code', 'label' => 'Code', 'type' => 'text'],
            ['name' => 'phone', 'label' => 'Phone', 'type' => 'text'],
            ['name' => 'email', 'label' => 'Email', 'type' => 'text'],
            ['name' => 'address', 'label' => 'Address', 'type' => 'textarea'],
            ['name' => 'city', 'label' => 'City', 'type' => 'text'],
            ['name' => 'country', 'label' => 'Country', 'type' => 'text'],
            ['name' => 'is_head_office', 'label' => 'Head office', 'type' => 'checkbox'],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox'],
        ];
    }
}
