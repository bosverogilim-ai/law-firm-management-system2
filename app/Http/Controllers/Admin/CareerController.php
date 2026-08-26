<?php

namespace App\Http\Controllers\Admin;

use App\Models\Career;

class CareerController extends CrudController
{
    protected string $model = Career::class;
    protected string $route = 'careers';
    protected string $singular = 'Career';
    protected string $plural = 'Careers';
    protected ?string $slugFrom = 'title';

    protected function columns(): array
    {
        return [
            ['field'=>'title','label'=>'Title'],
            ['field'=>'location','label'=>'Location'],
            ['field'=>'type','label'=>'Type'],
            ['field'=>'is_open','label'=>'Open','type'=>'bool'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name'=>'title','label'=>'Job title','type'=>'text','rules'=>'required|string|max:200'],
            ['name'=>'location','label'=>'Location','type'=>'text'],
            ['name'=>'type','label'=>'Employment type','type'=>'text'],
            ['name'=>'department','label'=>'Department','type'=>'text'],
            ['name'=>'summary','label'=>'Summary','type'=>'textarea'],
            ['name'=>'description','label'=>'Description','type'=>'wysiwyg'],
            ['name'=>'requirements','label'=>'Requirements','type'=>'wysiwyg'],
            ['name'=>'closing_date','label'=>'Closing date','type'=>'date'],
            ['name'=>'is_open','label'=>'Open for applications','type'=>'checkbox'],
        ];
    }
}
