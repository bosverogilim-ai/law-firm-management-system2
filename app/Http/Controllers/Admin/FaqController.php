<?php

namespace App\Http\Controllers\Admin;

use App\Models\Faq;

class FaqController extends CrudController
{
    protected string $model = Faq::class;
    protected string $route = 'faqs';
    protected string $singular = 'FAQ';
    protected string $plural = 'FAQs';

    protected function columns(): array
    {
        return [
            ['field'=>'question','label'=>'Question'],
            ['field'=>'category','label'=>'Category'],
            ['field'=>'is_active','label'=>'Active','type'=>'bool'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name'=>'category','label'=>'Category','type'=>'text'],
            ['name'=>'question','label'=>'Question','type'=>'text','rules'=>'required|string|max:255'],
            ['name'=>'answer','label'=>'Answer','type'=>'wysiwyg','rules'=>'required|string'],
            ['name'=>'sort_order','label'=>'Sort order','type'=>'number','rules'=>'nullable|integer'],
            ['name'=>'is_active','label'=>'Active','type'=>'checkbox'],
        ];
    }
}
