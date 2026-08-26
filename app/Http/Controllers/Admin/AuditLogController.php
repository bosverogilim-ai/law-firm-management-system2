<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\AuditLog;

class AuditLogController extends Controller
{
    public function index()
    {
        return view('admin.audit-logs.index', [
            'audits'     => AuditLog::with('user')->latest()->paginate(20),
            'activities' => ActivityLog::with('user')->latest()->take(30)->get(),
        ]);
    }
}
