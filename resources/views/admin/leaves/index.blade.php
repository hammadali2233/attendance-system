@extends('layouts.admin')

@section('content')
<h3 class="mb-4">Leave Requests</h3>

<div class="card shadow">
    <div class="card-body">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>#</th><th>Student</th><th>From</th><th>To</th>
                    <th>Reason</th><th>Status</th><th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leaves as $i => $leave)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $leave->user->name }}</td>
                    <td>{{ $leave->from_date }}</td>
                    <td>{{ $leave->to_date }}</td>
                    <td>{{ $leave->reason }}</td>
                    <td>
                        @if($leave->status == 'approved')
                            <span class="badge bg-success">Approved</span>
                        @elseif($leave->status == 'rejected')
                            <span class="badge bg-danger">Rejected</span>
                        @else
                            <span class="badge bg-warning">Pending</span>
                        @endif
                    </td>
                    <td>
                        @if($leave->status == 'pending')
                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                data-bs-target="#leaveModal{{ $leave->id }}">Review</button>

                        <div class="modal fade" id="leaveModal{{ $leave->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ route('admin.leaves.update', $leave->id) }}" method="POST">
                                        @csrf @method('PUT')
                                        <div class="modal-header">
                                            <h5 class="modal-title">Review Leave — {{ $leave->user->name }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label>Decision</label>
                                                <select name="status" class="form-control" required>
                                                    <option value="approved">Approve</option>
                                                    <option value="rejected">Reject</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label>Comment (optional)</label>
                                                <textarea name="comment" class="form-control" rows="3"></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button class="btn btn-dark">Submit</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @else
                            <span class="text-muted small">{{ $leave->admin_comment ?? 'No comment' }}</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted">No leave requests yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection