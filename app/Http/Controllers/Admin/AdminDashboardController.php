<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Leave;
use App\Models\Task;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalStudents    = User::role('student')->count();
        $totalPresent     = Attendance::where('date', now()->toDateString())->count();
        $pendingLeaves    = Leave::where('status', 'pending')->count();
        $pendingTasks     = Task::where('status', 'submitted')->count();

        return view('admin.dashboard', compact(
            'totalStudents', 'totalPresent', 'pendingLeaves', 'pendingTasks'
        ));
    }
}