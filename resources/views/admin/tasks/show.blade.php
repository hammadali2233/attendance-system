@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between mb-4">
    <h3>Task: {{ $task->title }}</h3>
    <a href="{{ route('admin.tasks.index') }}" class="btn btn-secondary">← Back</a>
</div>

<div class="card shadow mb-4">
    <div class="card-header bg-dark text-white">Task Details</div>
    <div class="card-body">
        <p><strong>Assigned To:</strong> {{ $task->assignedTo->name ?? '-' }}</p>
        <p><strong>Status:</strong>
            @if($task->status == 'approved') <span class="badge bg-success">Approved</span>
            @elseif($task->status == 'rejected') <span class="badge bg-danger">Rejected</span>
            @elseif($task->status == 'submitted') <span class="badge bg-info">Submitted</span>
            @else <span class="badge bg-warning">Pending</span>
            @endif
        </p>
        <div class="mt-3">
            <strong>Description:</strong>
            <div class="p-3 bg-light rounded mt-2">{!! $task->description !!}</div>
        </div>
    </div>
</div>

@if($task->submission)
<div class="card shadow mb-4">
    <div class="card-header bg-info text-white">Student Submission</div>
    <div class="card-body">
        <p>{{ $task->submission }}</p>
    </div>
</div>

@if($task->status == 'submitted')
<div class="card shadow">
    <div class="card-header bg-dark text-white">Review Submission</div>
    <div class="card-body">
        <form action="{{ route('admin.tasks.review', $task->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label>Decision</label>
                <select name="status" class="form-control" required>
                    <option value="approved">Approve</option>
                    <option value="rejected">Reject</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Feedback (optional)</label>
                <textarea name="feedback" class="form-control" rows="3"></textarea>
            </div>
            <button class="btn btn-dark">Submit Review</button>
        </form>
    </div>
</div>
@endif
@else
<div class="alert alert-warning">Student has not submitted this task yet.</div>
@endif
@endsection