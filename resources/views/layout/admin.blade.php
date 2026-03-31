<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .navbar { background: #1a252f; }
        .navbar-brand { color: white !important; }
        .sidebar { background: #2c3e50; min-height: 100vh; padding-top: 20px; }
        .sidebar a { color: #ecf0f1; display: block; padding: 10px 20px; text-decoration: none; }
        .sidebar a:hover { background: #1a252f; }
        .sidebar .section-title { color: #7f8c8d; font-size: 11px; padding: 15px 20px 5px; text-transform: uppercase; }
        .main-content { padding: 30px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Admin Panel</a>
        <div class="ms-auto">
            <span class="text-white me-3">{{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button class="btn btn-sm btn-danger">Logout</button>
            </form>
        </div>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar">
            <div class="section-title">Main</div>
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <div class="section-title">Students</div>
            <a href="{{ route('admin.students.index') }}">All Students</a>
            <div class="section-title">Attendance</div>
            <a href="{{ route('admin.reports.index') }}">Reports</a>
            <a href="{{ route('admin.grades.index') }}">Grades</a>
            <div class="section-title">Leaves</div>
            <a href="{{ route('admin.leaves.index') }}">Leave Requests</a>
            <div class="section-title">Tasks</div>
            <a href="{{ route('admin.tasks.index') }}">All Tasks</a>
            <a href="{{ route('admin.tasks.create') }}">Assign Task</a>
            <div class="section-title">Settings</div>
            <a href="{{ route('admin.roles.index') }}">Roles & Permissions</a>
        </div>
        <div class="col-md-10 main-content">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>