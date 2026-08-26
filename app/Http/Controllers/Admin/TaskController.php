<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Matter;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::with('assignee', 'matter')->orderBy('sort_order')->get()->groupBy('status');
        return view('admin.tasks.index', [
            'columns' => ['todo' => 'To Do', 'in_progress' => 'In Progress', 'completed' => 'Completed'],
            'tasks'   => $tasks,
            'lawyers' => User::whereHas('role', fn ($q) => $q->whereIn('name', ['lawyer', 'staff', 'admin']))->pluck('name', 'id'),
            'matters' => Matter::pluck('title', 'id'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:200',
            'description' => 'nullable|string',
            'matter_id'   => 'nullable|exists:matters,id',
            'assigned_to' => 'nullable|exists:users,id',
            'priority'    => 'required|in:low,medium,high,urgent',
            'status'      => 'required|in:todo,in_progress,completed',
            'due_date'    => 'nullable|date',
        ]);
        $data['created_by'] = $request->user()->id;
        Task::create($data);
        return back()->with('success', 'Task created.');
    }

    public function update(Request $request, Task $task)
    {
        $data = $request->validate([
            'status'   => 'nullable|in:todo,in_progress,completed',
            'title'    => 'nullable|string|max:200',
            'priority' => 'nullable|in:low,medium,high,urgent',
        ]);
        if (($data['status'] ?? null) === 'completed') {
            $data['completed_at'] = now();
        }
        $task->update(array_filter($data, fn ($v) => $v !== null));
        return back()->with('success', 'Task updated.');
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return back()->with('success', 'Task deleted.');
    }
}
