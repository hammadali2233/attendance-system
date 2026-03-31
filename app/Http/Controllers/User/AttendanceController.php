<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Services\WhatsAppService;

class AttendanceController extends Controller
{
    public function markAttendance()
    {
        $today  = now()->toDateString();
        $exists = Attendance::where('user_id', auth()->id())
                            ->where('date', $today)
                            ->exists();

        if ($exists) {
            return back()->with('error', 'Attendance already marked for today.');
        }

        Attendance::create([
            'user_id' => auth()->id(),
            'date'    => $today,
            'status'  => 'present',
        ]);

        WhatsAppService::send(
            auth()->user()->phone,
            'Your attendance has been marked for ' . $today
        );

        return back()->with('success', 'Attendance marked successfully!');
    }

    public function viewAttendance()
    {
        $records = Attendance::where('user_id', auth()->id())
                             ->orderByDesc('date')
                             ->get();

        return view('user.attendance.index', compact('records'));
    }
}