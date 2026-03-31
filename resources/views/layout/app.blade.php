<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .navbar { background: #2c3e50; }
        .navbar-brand, .nav-link { color: white !important; }
        .sidebar { background: #34495e; min-height: 100vh; padding-top: 20px; }
        .sidebar a { color: #ecf0f1; display: block; padding: 10px 20px; text-decoration: none; }
        .sidebar a:hover { background: #2c3e50; }
        .main-content { padding: 30px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Attendance System</a>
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
            <a href="{{ route('user.dashboard') }}">Dashboard</a>
            <a href="{{ route('attendance.view') }}">My Attendance</a>
            <a href="{{ route('leave.index') }}">Leave Requests</a>
            <a href="{{ route('task.index') }}">My Tasks</a>
            <a href="{{ route('profile.show') }}">Profile</a>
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