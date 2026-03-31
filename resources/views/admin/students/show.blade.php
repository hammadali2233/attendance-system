@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between mb-4">
    <h3>{{ $student->name }}'s Attendance</h3>
    <a href="{{ route('admin.students.index') }}" class="btn btn-secondary">← Back</a>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-success shadow">
            <div class="card-body text-center">
                <h6>Present</h6>
                <h2>{{ $totalPresent }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-danger shadow">
            <div class="card-body text-center">
                <h6>Absent</h6>
                <h2>{{ $totalAbsent }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-warning shadow">
            <div class="card-body text-center">
                <h6>On Leave</h6>
                <h2>{{ $totalLeave }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="card shadow">
    <div class="card-body">
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr><th>#</th><th>Date</th><th>Day</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse($attendances as $i => $record)
                <tr>
                    <td>{{ $i + 1 }}</td>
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
                <tr><td colspan="4" class="text-center text-muted">No records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection