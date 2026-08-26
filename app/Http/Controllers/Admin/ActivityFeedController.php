<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\AuditLog;

class ActivityFeedController extends Controller
{
    public function index()
    {
        // Aggregate the audit trail into a readable, team-wide activity feed.
        $feed = AuditLog::with('user')->latest()->take(60)->get()->map(function ($log) {
            return (object) [
                'user'    => $log->user?->name ?? 'System',
                'action'  => $log->event,
                'subject' => class_basename($log->auditable_type).' #'.$log->auditable_id,
                'time'    => $log->created_at,
            ];
        });

        return view('admin.activity.index', [
            'feed'       => $feed,
            'activities' => ActivityLog::with('user')->latest()->take(40)->get(),
        ]);
    }
}
