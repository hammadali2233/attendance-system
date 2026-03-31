<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Leave;
use App\Models\Task;

class DashboardController extends Controller
{
    public function index()
    {
        $user          = auth()->user();
        $totalPresent  = Attendance::where('user_id', $user->id)->where('status', 'present')->count();
        $totalLeaves   = Leave::where('user_id', $user->id)->where('status', 'approved')->count();
        $pendingTasks  = Task::where('assigned_to', $user->id)->where('status', 'pending')->count();
        $markedToday   = Attendance::where('user_id', $user->id)->where('date', now()->toDateString())->exists();

        return view('user.dashboard', compact(
            'totalPresent', 'totalLeaves', 'pendingTasks', 'markedToday'
        ));
    }
}