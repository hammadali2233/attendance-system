@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-4">
    <h3>My Attendance Records</h3>
    <form action="{{ route('attendance.mark') }}" method="POST">
        @csrf
        <button class="btn btn-primary">Mark Today's Attendance</button>
    </form>
</div>

<div class="card shadow">
    <div class="card-body">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Date</th>
                    <th>Day</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($records as $index => $record)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $record->date }}</td>
                    <td>{{ \Carbon\Carbon::parse($record->date)->format('l') }}</td>
                    <td>
                        @if($record->status == 'present')
                            <span class="badge bg-success">Present</span>
                        @elseif($record->status == 'absent')
                            <span class="badge bg-danger">Absent</span>
                        @else
                            <span class="badge bg-warning">Leave</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">No attendance records yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection