@extends('layouts.admin')

@section('content')
<h3 class="mb-4">Attendance Reports</h3>

<div class="card shadow mb-4">
    <div class="card-header bg-dark text-white">Generate Report</div>
    <div class="card-body">
        <form action="{{ route('admin.reports.generate') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-3">
                    <label>Student (optional)</label>
                    <select name="user_id" class="form-control">
                        <option value="">All Students</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}">{{ $student->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label>From Date</label>
                    <input type="date" name="from" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label>To Date</label>
                    <input type="date" name="to" class="form-control" required>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button class="btn btn-dark w-100">Download PDF</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection