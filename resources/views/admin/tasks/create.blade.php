@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between mb-4">
    <h3>Assign New Task</h3>
    <a href="{{ route('admin.tasks.index') }}" class="btn btn-secondary">← Back</a>
</div>

<div class="card shadow">
    <div class="card-body">
        <form action="{{ route('admin.tasks.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Assign To</label>
                <select name="assigned_to" class="form-control" required>
                    <option value="">Select Student</option>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}">{{ $student->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label>Task Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Task Description</label>
                <textarea name="description" id="description" class="form-control" rows="6" required></textarea>
            </div>
            <button class="btn btn-dark">Assign Task</button>
        </form>
    </div>
</div>

<!-- CKEditor -->
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>CKEDITOR.replace('description');</script>
@endsection