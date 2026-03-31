@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h3>Welcome, {{ auth()->user()->name }}</h3>
        <p class="text-muted">{{ now()->format('l, d F Y') }}</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5>Total Present Days</h5>
                <h2>{{ $totalPresent }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5>Approved Leaves</h5>
                <h2>{{ $totalLeaves }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5>Pending Tasks</h5>
                <h2>{{ $pendingTasks }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-body text-center">
                <h5>Mark Attendance</h5>
                <p class="text-muted">Mark your attendance for today</p>
                @if($markedToday)
                    <button class="btn btn-success w-100" disabled>Already Marked Today</button>
                @else
                    <form action="{{ route('attendance.mark') }}" method="POST">
                        @csrf
                        <button class="btn btn-primary w-100">Mark Attendance</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-body text-center">
                <h5>Mark Leave</h5>
                <p class="text-muted">Send a leave request to admin</p>
                <a href="{{ route('leave.index') }}" class="btn btn-warning w-100">Go to Leave</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-body text-center">
                <h5>View Attendance</h5>
                <p class="text-muted">See your attendance records</p>
                <a href="{{ route('attendance.view') }}" class="btn btn-info w-100">View Records</a>
            </div>
        </div>
    </div>
</div>
@endsection