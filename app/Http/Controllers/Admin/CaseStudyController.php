<?php

namespace App\Http\Controllers\Admin;

use App\Models\CaseStudy;

class CaseStudyController extends CrudController
{
    protected string $model = CaseStudy::class;
    protected string $route = 'case-studies';
    protected string $singular = 'Case Study';
    protected string $plural = 'Case Studies';
    protected ?string $slugFrom = 'title';

    protected function columns(): array
    {
        return [
            ['field'=>'image','label'=>'Image','type'=>'image'],
            ['field'=>'title','label'=>'Title'],
            ['field'=>'result','label'=>'Result'],
            ['field'=>'is_featured','label'=>'Featured','type'=>'bool'],
            ['field'=>'is_active','label'=>'Active','type'=>'bool'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name'=>'title','label'=>'Title','type'=>'text','rules'=>'required|string|max:200'],
            ['name'=>'practice_area_id','label'=>'Practice Area','type'=>'select','options'=>\App\Models\PracticeArea::pluck('title','id')->toArray()],
            ['name'=>'client_name','label'=>'Client (display)','type'=>'text'],
            ['name'=>'image','label'=>'Cover Image (shown on listing & inside the page)','type'=>'image'],
            ['name'=>'banner_image','label'=>'Page Banner Image (1920×500 recommended)','type'=>'image'],
            ['name'=>'result','label'=>'Result / outcome','type'=>'text'],
            ['name'=>'excerpt','label'=>'Excerpt','type'=>'textarea'],
            ['name'=>'body','label'=>'Body','type'=>'wysiwyg'],
            ['name'=>'case_date','label'=>'Case date','type'=>'date'],
            ['name'=>'sort_order','label'=>'Sort order','type'=>'number','rules'=>'nullable|integer'],
            ['name'=>'is_featured','label'=>'Featured','type'=>'checkbox'],
            ['name'=>'is_active','label'=>'Active','type'=>'checkbox'],
        ];
    }
}
