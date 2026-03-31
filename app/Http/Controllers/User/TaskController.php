<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::where('assigned_to', auth()->id())
                     ->orderByDesc('created_at')
                     ->get();

        return view('user.tasks.index', compact('tasks'));
    }

    public function submit(Request $request, Task $task)
    {
        $request->validate([
            'submission' => 'required|string',
        ]);

        $task->update([
            'submission' => $request->submission,
            'status'     => 'submitted',
        ]);

        return back()->with('success', 'Task submitted successfully!');
    }
}