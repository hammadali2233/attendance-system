@extends('layouts.admin')

@section('content')
<div class="page-title"><i class="bi bi-speedometer2 me-2"></i>Dashboard</div>
<div class="page-subtitle">Welcome back, {{ auth()->user()->name }}! Here's what's happening today.</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #1565C0, #1976D2);">
            <i class="bi bi-people-fill stat-icon"></i>
            <h6>Total Students</h6>
            <h2>{{ $totalStudents }}</h2>
            <a href="{{ route('admin.students.index') }}" class="text-white small mt-2 d-block">View All →</a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #2E7D32, #388E3C);">
            <i class="bi bi-calendar-check stat-icon"></i>
            <h6>Present Today</h6>
            <h2>{{ $totalPresent }}</h2>
            <a href="{{ route('admin.reports.index') }}" class="text-white small mt-2 d-block">View Reports →</a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #E65100, #F57C00);">
            <i class="bi bi-calendar-x stat-icon"></i>
            <h6>Pending Leaves</h6>
            <h2>{{ $pendingLeaves }}</h2>
            <a href="{{ route('admin.leaves.index') }}" class="text-white small mt-2 d-block">View Leaves →</a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #6A1B9A, #7B1FA2);">
            <i class="bi bi-check2-square stat-icon"></i>
            <h6>Tasks to Review</h6>
            <h2>{{ $pendingTasks }}</h2>
            <a href="{{ route('admin.tasks.index') }}" class="text-white small mt-2 d-block">View Tasks →</a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <i class="bi bi-lightning-fill me-2"></i>Quick Actions
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.students.index') }}" class="btn btn-outline-primary">
                        <i class="bi bi-people-fill me-2"></i>Manage Students
                    </a>
                    <a href="{{ route('admin.leaves.index') }}" class="btn btn-outline-warning">
                        <i class="bi bi-calendar-x me-2"></i>Review Leave Requests
                    </a>
                    <a href="{{ route('admin.tasks.create') }}" class="btn btn-outline-success">
                        <i class="bi bi-plus-circle me-2"></i>Assign New Task
                    </a>
                    <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-info">
                        <i class="bi bi-file-pdf me-2"></i>Generate Report
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <i class="bi bi-info-circle me-2"></i>System Info
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <td class="text-muted">Today's Date</td>
                        <td><strong>{{ now()->format('l, d F Y') }}</strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Total Students</td>
                        <td><strong>{{ $totalStudents }}</strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Present Today</td>
                        <td><strong class="text-success">{{ $totalPresent }}</strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Pending Leaves</td>
                        <td><strong class="text-warning">{{ $pendingLeaves }}</strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Tasks to Review</td>
                        <td><strong class="text-danger">{{ $pendingTasks }}</strong></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection