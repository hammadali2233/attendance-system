@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card shadow mb-4">
            <div class="card-header bg-dark text-white">Add Grade Level</div>
            <div class="card-body">
                <form action="{{ route('admin.grades.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label>Grade Label (e.g. A, B+)</label>
                        <input type="text" name="grade_label" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Min Present Days</label>
                        <input type="number" name="min_days" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Max Present Days</label>
                        <input type="number" name="max_days" class="form-control" required>
                    </div>
                    <button class="btn btn-dark w-100">Add Grade</button>
                </form>
            </div>
        </div>

        <div class="card shadow">
            <div class="card-header bg-dark text-white">Grade Levels</div>
            <div class="card-body p-0">
                <table class="table table-bordered mb-0">
                    <thead class="table-dark">
                        <tr><th>Grade</th><th>Min</th><th>Max</th><th></th></tr>
                    </thead>
                    <tbody>
                        @forelse($grades as $grade)
                        <tr>
                            <td><strong>{{ $grade->grade_label }}</strong></td>
                            <td>{{ $grade->min_days }}</td>
                            <td>{{ $grade->max_days }}</td>
                            <td>
                                <form action="{{ route('admin.grades.destroy', $grade->id) }}" method="POST"
                                      onsubmit="return confirm('Delete?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger">×</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted">No grades yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">Student Grades</div>
            <div class="card-body">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr><th>#</th><th>Student</th><th>Present Days</th><th>Grade</th></tr>
                    </thead>
                    <tbody>
                        @forelse($students as $i => $student)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $student->name }}</td>
                            <td>{{ $student->present_days }}</td>
                            <td>
                                <span class="badge bg-{{ $student->grade_label == 'N/A' ? 'secondary' : 'primary' }} fs-6">
                                    {{ $student->grade_label }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted">No students found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection