@extends('layouts.app')

@section('content')
<div class="page-title"><i class="bi bi-house-fill me-2"></i>Dashboard</div>
<div class="page-subtitle">Welcome back, {{ auth()->user()->name }}! — {{ now()->format('l, d F Y') }}</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="stat-card" style="background: linear-gradient(135deg, #1565C0, #1976D2);">
            <i class="bi bi-calendar-check stat-icon"></i>
            <h6>Total Present Days</h6>
            <h2>{{ $totalPresent }}</h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="background: linear-gradient(135deg, #00838F, #00ACC1);">
            <i class="bi bi-calendar-x stat-icon"></i>
            <h6>Approved Leaves</h6>
            <h2>{{ $totalLeaves }}</h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="background: linear-gradient(135deg, #E65100, #F57C00);">
            <i class="bi bi-check2-square stat-icon"></i>
            <h6>Pending Tasks</h6>
            <h2>{{ $pendingTasks }}</h2>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center p-4">
                <div class="mb-3">
                    <i class="bi bi-calendar-check" style="font-size:48px; color:#1565C0;"></i>
                </div>
                <h5 class="fw-bold">Mark Attendance</h5>
                <p class="text-muted small">Mark your attendance for today</p>
                @if($markedToday)
                    <button class="btn btn-success w-100" disabled>
                        <i class="bi bi-check-circle me-2"></i>Already Marked Today
                    </button>
                @else
                    <form action="{{ route('attendance.mark') }}" method="POST">
                        @csrf
                        <button class="btn btn-primary w-100">
                            <i class="bi bi-fingerprint me-2"></i>Mark Attendance
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center p-4">
                <div class="mb-3">
                    <i class="bi bi-calendar-x" style="font-size:48px; color:#F57C00;"></i>
                </div>
                <h5 class="fw-bold">Leave Request</h5>
                <p class="text-muted small">Submit a leave request to admin</p>
                <a href="{{ route('leave.index') }}" class="btn btn-warning w-100 text-white">
                    <i class="bi bi-send me-2"></i>Go to Leave
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center p-4">
                <div class="mb-3">
                    <i class="bi bi-graph-up" style="font-size:48px; color:#00ACC1;"></i>
                </div>
                <h5 class="fw-bold">View Attendance</h5>
                <p class="text-muted small">See your attendance records</p>
                <a href="{{ route('attendance.view') }}" class="btn btn-info w-100 text-white">
                    <i class="bi bi-eye me-2"></i>View Records
                </a>
            </div>
        </div>
    </div>
</div>
@endsection