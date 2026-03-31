@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between mb-4">
    <h3>All Tasks</h3>
    <a href="{{ route('admin.tasks.create') }}" class="btn btn-dark">+ Assign New Task</a>
</div>

<div class="card shadow">
    <div class="card-body">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr><th>#</th><th>Title</th><th>Assigned To</th><th>Status</th><th>Date</th><th>Action</th></tr>
            </thead>
            <tbody>
                @forelse($tasks as $i => $task)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $task->title }}</td>
                    <td>{{ $task->assignedTo->name ?? '-' }}</td>
                    <td>
                        @if($task->status == 'approved')
                            <span class="badge bg-success">Approved</span>
                        @elseif($task->status == 'rejected')
                            <span class="badge bg-danger">Rejected</span>
                        @elseif($task->status == 'submitted')
                            <span class="badge bg-info">Submitted</span>
                        @else
                            <span class="badge bg-warning">Pending</span>
                        @endif
                    </td>
                    <td>{{ $task->created_at->format('d M Y') }}</td>
                    <td>
                        <a href="{{ route('admin.tasks.show', $task->id) }}" class="btn btn-sm btn-primary">View</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted">No tasks yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection