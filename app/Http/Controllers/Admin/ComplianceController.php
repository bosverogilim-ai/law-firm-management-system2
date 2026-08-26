<?php

namespace App\Http\Controllers\Admin;

use App\Models\ComplianceItem;

class ComplianceController extends CrudController
{
    protected string $model = ComplianceItem::class;
    protected string $route = 'compliance';
    protected string $singular = 'Compliance Item';
    protected string $plural = 'Compliance Register';
    protected array $with = ['responsible'];

    protected function columns(): array
    {
        return [
        ['field'=>'title','label'=>'Item'],
        ['field'=>'category','label'=>'Category'],
        ['field'=>'frequency','label'=>'Frequency'],
        ['field'=>'due_date','label'=>'Due'],
        ['field'=>'status','label'=>'Status'],
    ];
    }

    protected function fields(): array
    {
        return [
        ['name'=>'title','label'=>'Title','type'=>'text','rules'=>'required|string|max:200'],
        ['name'=>'category','label'=>'Category','type'=>'text'],
        ['name'=>'description','label'=>'Description','type'=>'textarea'],
        ['name'=>'frequency','label'=>'Frequency','type'=>'select','options'=>['once'=>'Once','monthly'=>'Monthly','quarterly'=>'Quarterly','annually'=>'Annually']],
        ['name'=>'due_date','label'=>'Due date','type'=>'date'],
        ['name'=>'completed_date','label'=>'Completed date','type'=>'date'],
        ['name'=>'status','label'=>'Status','type'=>'select','options'=>['pending'=>'Pending','in_progress'=>'In Progress','compliant'=>'Compliant','overdue'=>'Overdue']],
        ['name'=>'responsible_id','label'=>'Responsible','type'=>'select','options'=>\App\Models\User::pluck('name','id')->toArray()],
        ['name'=>'notes','label'=>'Notes','type'=>'textarea'],
    ];
    }
}
