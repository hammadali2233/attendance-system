<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\User;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;

class TaskAdminController extends Controller
{
    public function index()
    {
        $tasks = Task::with('assignedTo', 'assignedBy')->latest()->get();
        return view('admin.tasks.index', compact('tasks'));
    }

    public function create()
    {
        $students = User::role('student')->get();
        return view('admin.tasks.create', compact('students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'assigned_to' => 'required|exists:users,id',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $task = Task::create([
            'assigned_by' => auth()->id(),
            'assigned_to' => $request->assigned_to,
            'title'       => $request->title,
            'description' => $request->description,
            'status'      => 'pending',
        ]);

        WhatsAppService::send(
            $task->assignedTo->phone,
            'A new task has been assigned to you: ' . $request->title
        );

        return redirect()->route('admin.tasks.index')
                         ->with('success', 'Task assigned successfully.');
    }

    public function show(Task $task)
    {
        return view('admin.tasks.show', compact('task'));
    }

    public function review(Request $request, Task $task)
    {
        $request->validate([
            'status'   => 'required|in:approved,rejected',
            'feedback' => 'nullable|string|max:500',
        ]);

        $task->update([
            'status'   => $request->status,
            'feedback' => $request->feedback,
        ]);

        WhatsAppService::send(
            $task->assignedTo->phone,
            'Your task "' . $task->title . '" has been ' . $request->status . '.'
        );

        return back()->with('success', 'Task reviewed successfully.');
    }
}