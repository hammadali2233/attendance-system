<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #f0f4f8; font-family: 'Segoe UI', sans-serif; }
        .top-navbar {
            background: linear-gradient(135deg, #0D47A1, #1565C0);
            padding: 0 24px; height: 64px;
            display: flex; align-items: center; justify-content: space-between;
            box-shadow: 0 2px 10px rgba(13,71,161,0.4);
            position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
        }
        .top-navbar .brand { color: white; font-size: 20px; font-weight: 700; text-decoration: none; }
        .top-navbar .brand span { color: #90CAF9; }
        .navbar-right { display: flex; align-items: center; gap: 16px; }
        .navbar-right .user-info { color: white; font-size: 14px; text-align: right; }
        .navbar-right .user-info strong { display: block; font-size: 15px; }
        .navbar-right .user-info small { color: #90CAF9; }
        .btn-logout {
            background: rgba(255,255,255,0.15); color: white;
            border: 1px solid rgba(255,255,255,0.3);
            padding: 6px 16px; border-radius: 6px; font-size: 13px;
            cursor: pointer; transition: all 0.2s;
        }
        .btn-logout:hover { background: rgba(255,255,255,0.25); }
        .sidebar {
            background: #ffffff; width: 240px;
            min-height: calc(100vh - 64px);
            position: fixed; top: 64px; left: 0;
            border-right: 1px solid #e3e8f0;
            padding: 20px 0;
            box-shadow: 2px 0 8px rgba(0,0,0,0.04);
            overflow-y: auto;
        }
        .sidebar .nav-section {
            font-size: 10px; font-weight: 700; color: #90A4AE;
            text-transform: uppercase; letter-spacing: 1.2px;
            padding: 16px 20px 6px;
        }
        .sidebar a {
            display: flex; align-items: center; gap: 10px;
            color: #455A64; padding: 10px 20px;
            text-decoration: none; font-size: 14px; font-weight: 500;
            border-left: 3px solid transparent; transition: all 0.2s;
        }
        .sidebar a:hover {
            background: #E3F2FD; color: #0D47A1;
            border-left-color: #0D47A1;
        }
        .sidebar a i { width: 18px; font-size: 15px; }
        .main-content {
            margin-left: 240px; margin-top: 64px;
            padding: 30px; min-height: calc(100vh - 64px);
        }
        .stat-card {
            border-radius: 12px; padding: 24px; color: white;
            margin-bottom: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            position: relative; overflow: hidden;
        }
        .stat-card::after {
            content: ''; position: absolute;
            top: -20px; right: -20px;
            width: 80px; height: 80px;
            border-radius: 50%; background: rgba(255,255,255,0.1);
        }
        .stat-card h6 { font-size: 13px; opacity: 0.85; margin-bottom: 8px; }
        .stat-card h2 { font-size: 36px; font-weight: 700; margin: 0; }
        .stat-card .stat-icon {
            position: absolute; right: 20px; top: 50%;
            transform: translateY(-50%); font-size: 48px; opacity: 0.2;
        }
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,0.06); }
        .card-header { border-radius: 12px 12px 0 0 !important; padding: 16px 20px; font-weight: 600; }
        .page-title { font-size: 24px; font-weight: 700; color: #0D47A1; margin-bottom: 4px; }
        .page-subtitle { font-size: 13px; color: #90A4AE; margin-bottom: 24px; }
        .btn-primary {
            background: linear-gradient(135deg, #0D47A1, #1565C0);
            border: none; border-radius: 8px; padding: 8px 20px; font-weight: 500;
        }
        .btn-primary:hover { background: linear-gradient(135deg, #0A3880, #0D47A1); }
        .table thead th {
            background: #0D47A1; color: white;
            font-weight: 600; font-size: 13px; border: none; padding: 12px 16px;
        }
        .table tbody td { padding: 12px 16px; vertical-align: middle; font-size: 14px; }
        .table tbody tr:hover { background: #F5F9FF; }
        .badge { padding: 5px 10px; border-radius: 6px; font-size: 12px; font-weight: 500; }
        .alert { border-radius: 10px; border: none; }
        .alert-success { background: #E8F5E9; color: #2E7D32; }
        .alert-danger { background: #FFEBEE; color: #C62828; }
    </style>
</head>
<body>

<nav class="top-navbar">
    <a href="{{ route('admin.dashboard') }}" class="brand">
        <i class="bi bi-shield-fill me-2"></i>Admin<span>Panel</span>
    </a>
    <div class="navbar-right">
        <div class="user-info">
            <strong>{{ auth()->user()->name }}</strong>
            <small>Administrator</small>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn-logout">
                <i class="bi bi-box-arrow-right me-1"></i>Logout
            </button>
        </form>
    </div>
</nav>

<div class="sidebar">
    <div class="nav-section">Main</div>
    <a href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <div class="nav-section">Students</div>
    <a href="{{ route('admin.students.index') }}"><i class="bi bi-people-fill"></i> All Students</a>
    <div class="nav-section">Attendance</div>
    <a href="{{ route('admin.reports.index') }}"><i class="bi bi-bar-chart-fill"></i> Reports</a>
    <a href="{{ route('admin.grades.index') }}"><i class="bi bi-star-fill"></i> Grades</a>
    <div class="nav-section">Leaves</div>
    <a href="{{ route('admin.leaves.index') }}"><i class="bi bi-calendar-x"></i> Leave Requests</a>
    <div class="nav-section">Tasks</div>
    <a href="{{ route('admin.tasks.index') }}"><i class="bi bi-check2-square"></i> All Tasks</a>
    <a href="{{ route('admin.tasks.create') }}"><i class="bi bi-plus-circle-fill"></i> Assign Task</a>
    <div class="nav-section">Settings</div>
    <a href="{{ route('admin.roles.index') }}"><i class="bi bi-person-lock"></i> Roles & Permissions</a>
</div>

<div class="main-content">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4">
            <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>