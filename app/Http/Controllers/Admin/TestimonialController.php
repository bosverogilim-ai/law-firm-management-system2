<?php

namespace App\Http\Controllers\Admin;

use App\Models\Testimonial;

class TestimonialController extends CrudController
{
    protected string $model = Testimonial::class;
    protected string $route = 'testimonials';
    protected string $singular = 'Testimonial';
    protected string $plural = 'Testimonials';

    protected function columns(): array
    {
        return [
            ['field'=>'photo','label'=>'Photo','type'=>'image'],
            ['field'=>'client_name','label'=>'Client'],
            ['field'=>'client_title','label'=>'Title'],
            ['field'=>'rating','label'=>'Rating'],
            ['field'=>'is_active','label'=>'Active','type'=>'bool'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name'=>'client_name','label'=>'Client name','type'=>'text','rules'=>'required|string|max:150'],
            ['name'=>'client_title','label'=>'Client title / role','type'=>'text'],
            ['name'=>'photo','label'=>'Photo','type'=>'image'],
            ['name'=>'content','label'=>'Testimonial','type'=>'textarea','rules'=>'required|string'],
            ['name'=>'rating','label'=>'Rating (1-5)','type'=>'number','rules'=>'nullable|integer|min:1|max:5'],
            ['name'=>'sort_order','label'=>'Sort order','type'=>'number','rules'=>'nullable|integer'],
            ['name'=>'is_active','label'=>'Active','type'=>'checkbox'],
        ];
    }
}
