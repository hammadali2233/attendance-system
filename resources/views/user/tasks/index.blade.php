@extends('layouts.app')

@section('content')
<h3 class="mb-4">My Tasks</h3>

@forelse($tasks as $task)
<div class="card shadow mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ $task->title }}</h5>
        @if($task->status == 'approved')
            <span class="badge bg-success">Approved</span>
        @elseif($task->status == 'rejected')
            <span class="badge bg-danger">Rejected</span>
        @elseif($task->status == 'submitted')
            <span class="badge bg-info">Submitted</span>
        @else
            <span class="badge bg-warning">Pending</span>
        @endif
    </div>
    <div class="card-body">
        <div class="mb-3">
            <strong>Task Description:</strong>
            <div class="mt-2 p-3 bg-light rounded">{!! $task->description !!}</div>
        </div>

        @if($task->feedback)
            <div class="alert alert-info">
                <strong>Admin Feedback:</strong> {{ $task->feedback }}
            </div>
        @endif

        @if($task->status == 'pending')
        <form action="{{ route('task.submit', $task->id) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label><strong>Your Submission</strong></label>
                <textarea name="submission" class="form-control" rows="4" required></textarea>
            </div>
            <button class="btn btn-primary">Submit Task</button>
        </form>
        @elseif($task->submission)
            <div class="mt-3">
                <strong>Your Submission:</strong>
                <div class="p-3 bg-light rounded mt-2">{{ $task->submission }}</div>
            </div>
        @endif
    </div>
    <div class="card-footer text-muted">
        Assigned on {{ $task->created_at->format('d M Y') }}
    </div>
</div>
@empty
<div class="alert alert-info">No tasks assigned yet.</div>
@endforelse
@endsection