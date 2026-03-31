<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Leave;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;

class LeaveApprovalController extends Controller
{
    public function index()
    {
        $leaves = Leave::with('user')->latest()->get();
        return view('admin.leaves.index', compact('leaves'));
    }

    public function update(Request $request, Leave $leave)
    {
        $request->validate([
            'status'  => 'required|in:approved,rejected',
            'comment' => 'nullable|string|max:500',
        ]);

        $leave->update([
            'status'        => $request->status,
            'admin_comment' => $request->comment,
        ]);

        WhatsAppService::send(
            $leave->user->phone,
            'Your leave request from ' . $leave->from_date . ' to ' . $leave->to_date . ' has been ' . $request->status . '.'
        );

        return back()->with('success', 'Leave status updated.');
    }
}