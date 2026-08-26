<?php

namespace App\Services;

use App\Models\Deadline;
use App\Models\Matter;
use App\Models\NotificationFeed;
use App\Models\SiteSetting;
use App\Models\Task;
use App\Models\User;
use App\Models\WorkflowRule;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;

/**
 * Evaluates and runs active workflow rules when a trigger event fires.
 */
class WorkflowEngine
{
    public static function fire(string $event, Model $subject): void
    {
        if (! Schema::hasTable('workflow_rules')) {
            return;
        }

        $rules = WorkflowRule::where('is_active', true)
            ->where('trigger_event', $event)
            ->get();

        foreach ($rules as $rule) {
            try {
                static::runAction($rule, $subject);
                $rule->increment('run_count');
                $rule->forceFill(['last_run_at' => now()])->saveQuietly();
            } catch (\Throwable $e) {
                report($e);
            }
        }
    }

    protected static function runAction(WorkflowRule $rule, Model $subject): void
    {
        switch ($rule->action) {
            case 'create_task':
                $matterId = $subject instanceof Matter ? $subject->id : ($subject->matter_id ?? null);
                $assignee = $subject instanceof Matter ? $subject->lead_lawyer_id : null;
                Task::create([
                    'title'       => $rule->name.': '.(static::label($subject)),
                    'matter_id'   => $matterId,
                    'assigned_to' => $assignee,
                    'created_by'  => $assignee,
                    'status'      => 'todo',
                    'priority'    => 'medium',
                    'due_date'    => now()->addDays(3),
                ]);
                break;

            case 'create_deadline':
                if ($subject instanceof Matter) {
                    Deadline::create([
                        'matter_id'   => $subject->id,
                        'title'       => $rule->name,
                        'due_at'      => now()->addDays(7),
                        'priority'    => 'medium',
                        'assigned_to' => $subject->lead_lawyer_id,
                    ]);
                }
                break;

            case 'notify_user':
                $admins = User::whereHas('role', fn ($q) => $q->whereIn('name', ['super-admin', 'admin']))->pluck('id');
                foreach ($admins as $uid) {
                    NotificationFeed::create([
                        'user_id' => $uid,
                        'type'    => 'workflow',
                        'title'   => $rule->name,
                        'body'    => static::label($subject),
                    ]);
                }
                break;

            case 'send_email':
                $to = SiteSetting::get('contact_email', 'info@valourchambers.com');
                Mail::raw($rule->name.' — '.static::label($subject), function ($m) use ($to, $rule) {
                    $m->to($to)->subject('Workflow: '.$rule->name);
                });
                break;
        }
    }

    protected static function label(Model $subject): string
    {
        return class_basename($subject).' '.($subject->matter_ref ?? $subject->title ?? $subject->name ?? '#'.$subject->getKey());
    }
}
