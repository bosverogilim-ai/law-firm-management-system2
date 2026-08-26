<?php

namespace App\Http\Controllers\Admin;

use App\Models\PerformanceReview;

class PerformanceReviewController extends CrudController
{
    protected string $model = PerformanceReview::class;
    protected string $route = 'performance-reviews';
    protected string $singular = 'Performance Review';
    protected string $plural = 'Performance Reviews';
    protected array $with = ['user'];

    protected function columns(): array
    {
        return [
        ['field'=>'user.name','label'=>'Employee'],
        ['field'=>'period','label'=>'Period'],
        ['field'=>'rating','label'=>'Rating'],
        ['field'=>'status','label'=>'Status'],
    ];
    }

    protected function fields(): array
    {
        return [
        ['name'=>'user_id','label'=>'Employee','type'=>'select','options'=>\App\Models\User::pluck('name','id')->toArray(),'rules'=>'required'],
        ['name'=>'reviewer_id','label'=>'Reviewer','type'=>'select','options'=>\App\Models\User::pluck('name','id')->toArray()],
        ['name'=>'period','label'=>'Period (e.g. Q1 2026)','type'=>'text'],
        ['name'=>'rating','label'=>'Rating (1-5)','type'=>'number','rules'=>'nullable|integer|min:1|max:5'],
        ['name'=>'strengths','label'=>'Strengths','type'=>'textarea'],
        ['name'=>'improvements','label'=>'Areas to improve','type'=>'textarea'],
        ['name'=>'goals','label'=>'Goals','type'=>'textarea'],
        ['name'=>'status','label'=>'Status','type'=>'select','options'=>['draft'=>'Draft','completed'=>'Completed']],
        ['name'=>'review_date','label'=>'Review date','type'=>'date'],
    ];
    }
}
