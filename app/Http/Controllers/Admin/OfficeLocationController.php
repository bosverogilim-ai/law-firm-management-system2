<?php

namespace App\Http\Controllers\Admin;

use App\Models\OfficeLocation;

class OfficeLocationController extends CrudController
{
    protected string $model = OfficeLocation::class;
    protected string $route = 'locations';
    protected string $singular = 'Office Location';
    protected string $plural = 'Office Locations';

    protected function columns(): array
    {
        return [
            ['field'=>'name','label'=>'Name'],
            ['field'=>'city','label'=>'City'],
            ['field'=>'phone','label'=>'Phone'],
            ['field'=>'is_active','label'=>'Active','type'=>'bool'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name'=>'name','label'=>'Name','type'=>'text','rules'=>'required|string|max:150'],
            ['name'=>'address','label'=>'Address','type'=>'textarea','rules'=>'required|string'],
            ['name'=>'city','label'=>'City','type'=>'text'],
            ['name'=>'country','label'=>'Country','type'=>'text'],
            ['name'=>'phone','label'=>'Phone','type'=>'text'],
            ['name'=>'email','label'=>'Email','type'=>'text'],
            ['name'=>'hours','label'=>'Office hours','type'=>'text'],
            ['name'=>'map_embed','label'=>'Map embed URL','type'=>'text'],
            ['name'=>'sort_order','label'=>'Sort order','type'=>'number','rules'=>'nullable|integer'],
            ['name'=>'is_active','label'=>'Active','type'=>'checkbox'],
        ];
    }
}
