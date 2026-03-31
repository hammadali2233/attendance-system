<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Leave;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;

class LeaveController extends Controller
{
    public function index()
    {
        $leaves = Leave::where('user_id', auth()->id())
                       ->orderByDesc('created_at')
                       ->get();

        return view('user.leave.index', compact('leaves'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'from_date' => 'required|date',
            'to_date'   => 'required|date|after_or_equal:from_date',
            'reason'    => 'required|string|max:500',
        ]);

        Leave::create([
            'user_id'   => auth()->id(),
            'from_date' => $request->from_date,
            'to_date'   => $request->to_date,
            'reason'    => $request->reason,
            'status'    => 'pending',
        ]);

        WhatsAppService::send(
            auth()->user()->phone,
            'Your leave request has been submitted and is pending approval.'
        );

        return back()->with('success', 'Leave request submitted!');
    }
}