<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $students = User::role('student')->get();
        return view('admin.reports.index', compact('students'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'from' => 'required|date',
            'to'   => 'required|date|after_or_equal:from',
        ]);

        $query = Attendance::with('user')
                           ->whereBetween('date', [$request->from, $request->to]);

        if ($request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        $records     = $query->orderBy('date')->get();
        $totalPresent = $records->where('status', 'present')->count();
        $totalAbsent  = $records->where('status', 'absent')->count();
        $totalLeave   = $records->where('status', 'leave')->count();

        $pdf = Pdf::loadView('admin.reports.pdf', compact(
            'records', 'totalPresent', 'totalAbsent', 'totalLeave'
        ));

        return $pdf->download('attendance-report.pdf');
    }
}