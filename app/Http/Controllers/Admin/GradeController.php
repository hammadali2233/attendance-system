<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Grade;
use App\Models\User;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function index()
    {
        $grades   = Grade::orderBy('min_days', 'desc')->get();
        $students = User::role('student')->get()->map(function ($student) {
            $presentDays    = Attendance::where('user_id', $student->id)
                                        ->where('status', 'present')
                                        ->count();
            $grade          = Grade::where('min_days', '<=', $presentDays)
                                   ->where('max_days', '>=', $presentDays)
                                   ->first();
            $student->present_days  = $presentDays;
            $student->grade_label   = $grade ? $grade->grade_label : 'N/A';
            return $student;
        });

        return view('admin.grades.index', compact('grades', 'students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'grade_label' => 'required|string|max:5',
            'min_days'    => 'required|integer|min:0',
            'max_days'    => 'required|integer|gte:min_days',
        ]);

        Grade::create($request->only('grade_label', 'min_days', 'max_days'));

        return back()->with('success', 'Grade added successfully.');
    }

    public function destroy(Grade $grade)
    {
        $grade->delete();
        return back()->with('success', 'Grade deleted.');
    }
}