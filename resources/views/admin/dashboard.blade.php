@extends('layouts.admin')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h3>Admin Dashboard</h3>
        <p class="text-muted">{{ now()->format('l, d F Y') }}</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary shadow">
            <div class="card-body">
                <h6>Total Students</h6>
                <h2>{{ $totalStudents }}</h2>
                <a href="{{ route('admin.students.index') }}" class="text-white small">View All →</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success shadow">
            <div class="card-body">
                <h6>Present Today</h6>
                <h2>{{ $totalPresent }}</h2>
                <a href="{{ route('admin.reports.index') }}" class="text-white small">View Reports →</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning shadow">
            <div class="card-body">
                <h6>Pending Leaves</h6>
                <h2>{{ $pendingLeaves }}</h2>
                <a href="{{ route('admin.leaves.index') }}" class="text-white small">View Leaves →</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-danger shadow">
            <div class="card-body">
                <h6>Tasks to Review</h6>
                <h2>{{ $pendingTasks }}</h2>
                <a href="{{ route('admin.tasks.index') }}" class="text-white small">View Tasks →</a>
            </div>
        </div>
    </div>
</div>
@endsection