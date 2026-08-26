<?php

namespace App\Http\Controllers\Admin;

use App\Models\WorkflowRule;

class WorkflowController extends CrudController
{
    protected string $model = WorkflowRule::class;
    protected string $route = 'workflows';
    protected string $singular = 'Workflow Rule';
    protected string $plural = 'Workflow Automation';

    protected function columns(): array
    {
        return [
        ['field'=>'name','label'=>'Rule'],
        ['field'=>'trigger_event','label'=>'Trigger'],
        ['field'=>'action','label'=>'Action'],
        ['field'=>'is_active','label'=>'Active','type'=>'bool'],
    ];
    }

    protected function fields(): array
    {
        return [
        ['name'=>'name','label'=>'Rule name','type'=>'text','rules'=>'required|string|max:150'],
        ['name'=>'trigger_event','label'=>'When (trigger)','type'=>'select','options'=>['matter.created'=>'A matter is created','lead.created'=>'A lead is created','invoice.overdue'=>'An invoice becomes overdue','consultation.booked'=>'A consultation is booked']],
        ['name'=>'action','label'=>'Then (action)','type'=>'select','options'=>['create_task'=>'Create a task','create_deadline'=>'Create a deadline','notify_user'=>'Notify a user','send_email'=>'Send an email']],
        ['name'=>'description','label'=>'Description','type'=>'textarea'],
        ['name'=>'is_active','label'=>'Active','type'=>'checkbox'],
    ];
    }
}
