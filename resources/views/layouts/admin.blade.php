<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — HealthCare</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body { background: #f0f2f5; }
        .sidebar {
            width: 240px; min-height: 100vh; background: #1a1a2e;
            position: fixed; top: 0; left: 0; z-index: 100; overflow-y: auto;
        }
        .sidebar-brand { padding: 20px 16px 12px; border-bottom: 1px solid rgba(255,255,255,.08); }
        .sidebar-brand a { color: #fff; text-decoration: none; font-weight: 700; font-size: 1.1rem; }
        .sidebar-nav { padding: 12px 0; }
        .sidebar-section { color: rgba(255,255,255,.35); font-size: .7rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; padding: 12px 16px 4px; }
        .sidebar-nav a {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 16px; color: rgba(255,255,255,.7); text-decoration: none; font-size: .9rem;
            border-left: 3px solid transparent; transition: all .15s;
        }
        .sidebar-nav a:hover, .sidebar-nav a.active { color: #fff; background: rgba(255,255,255,.07); border-left-color: #0d6efd; }
        .main-content { margin-left: 240px; }
        .topbar { background: #fff; border-bottom: 1px solid #e9ecef; padding: 12px 24px; display: flex; align-items: center; justify-content: space-between; }
        .page-content { padding: 24px; }
        .stat-card { border: none; border-radius: 12px; }
        .table th { font-size: .82rem; text-transform: uppercase; letter-spacing: .04em; color: #6c757d; font-weight: 600; }
    </style>
    @stack('styles')
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-brand">
        <a href="{{ route('admin.dashboard') }}">
            <i class="bi bi-hospital me-2"></i>HealthCare Admin
        </a>
    </div>
    <nav class="sidebar-nav">
        <div class="sidebar-section">Overview</div>
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i>Dashboard
        </a>

        <div class="sidebar-section">Manage</div>
        <a href="{{ route('admin.hospitals.index') }}" class="{{ request()->routeIs('admin.hospitals*') ? 'active' : '' }}">
            <i class="bi bi-hospital"></i>Hospitals
        </a>
        <a href="{{ route('admin.doctors.index') }}" class="{{ request()->routeIs('admin.doctors*') ? 'active' : '' }}">
            <i class="bi bi-person-badge"></i>Doctors
        </a>
        <a href="{{ route('admin.clinics.index') }}" class="{{ request()->routeIs('admin.clinics*') ? 'active' : '' }}">
            <i class="bi bi-shop"></i>Clinics
        </a>
        <a href="{{ route('admin.centres.index') }}" class="{{ request()->routeIs('admin.centres*') ? 'active' : '' }}">
            <i class="bi bi-building-add"></i>Medical Centres
        </a>
        <a href="{{ route('admin.ambulances.index') }}" class="{{ request()->routeIs('admin.ambulances*') ? 'active' : '' }}">
            <i class="bi bi-truck"></i>Ambulances
        </a>

        <div class="sidebar-section">Site</div>
        <a href="{{ route('home') }}" target="_blank">
            <i class="bi bi-box-arrow-up-right"></i>View Site
        </a>
    </nav>
</div>

<!-- Main content -->
<div class="main-content">
    <div class="topbar">
        <h6 class="mb-0 fw-semibold text-muted">@yield('title', 'Dashboard')</h6>
        <div class="d-flex align-items-center gap-3">
            <span class="small text-muted"><i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" class="mb-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-0 rounded-0" role="alert">
        <div class="px-2">{{ session('success') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show mb-0 rounded-0" role="alert">
        <div class="px-2">
            <ul class="mb-0 small">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="page-content">
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
