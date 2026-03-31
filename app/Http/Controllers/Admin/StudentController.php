<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\User;

class StudentController extends Controller
{
    public function index()
    {
        $students = User::role('student')->get();
        return view('admin.students.index', compact('students'));
    }

    public function show(User $student)
    {
        $attendances = Attendance::where('user_id', $student->id)
                                 ->orderByDesc('date')
                                 ->get();

        $totalPresent = $attendances->where('status', 'present')->count();
        $totalAbsent  = $attendances->where('status', 'absent')->count();
        $totalLeave   = $attendances->where('status', 'leave')->count();

        return view('admin.students.show', compact(
            'student', 'attendances', 'totalPresent', 'totalAbsent', 'totalLeave'
        ));
    }

    public function destroy(User $student)
    {
        $student->delete();
        return back()->with('success', 'Student deleted successfully.');
    }
}