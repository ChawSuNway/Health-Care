<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Hospital Management System')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: #0d6efd;
            --emergency: #dc3545;
        }
        body { background: #f8f9fa; }
        .navbar-brand { font-weight: 700; font-size: 1.4rem; }
        .hero-section { background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%); color: #fff; padding: 80px 0; }
        .card { border: none; box-shadow: 0 2px 8px rgba(0,0,0,.07); transition: transform .2s, box-shadow .2s; }
        .card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(0,0,0,.12); }
        .badge-available { background: #198754; }
        .badge-busy { background: #ffc107; color: #000; }
        .badge-unavailable { background: #dc3545; }
        .btn-emergency { background: #dc3545; color: #fff; border: none; font-weight: 600; }
        .btn-emergency:hover { background: #b02a37; color: #fff; }
        .btn-callcentre { background: #0d6efd; color: #fff; border: none; font-weight: 600; }
        .btn-callcentre:hover { background: #0b5ed7; color: #fff; }
        .stat-card { border-radius: 12px; text-align: center; padding: 24px; }
        .section-title { font-weight: 700; color: #1a1a2e; border-left: 4px solid #0d6efd; padding-left: 12px; }
        .doctor-avatar { width: 80px; height: 80px; object-fit: cover; border-radius: 50%; }
        .map-btn { background: #198754; color: #fff; font-weight: 600; }
        .map-btn:hover { background: #157347; color: #fff; }
        footer { background: #1a1a2e; color: #adb5bd; }
        footer a { color: #adb5bd; text-decoration: none; }
        footer a:hover { color: #fff; }
        .ambulance-card.available { border-left: 4px solid #198754; }
        .ambulance-card.busy { border-left: 4px solid #ffc107; }
        .ambulance-card.offline { border-left: 4px solid #dc3545; }
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="bi bi-hospital me-2"></i>HealthCare
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('hospitals*') ? 'active' : '' }}" href="{{ route('hospitals.index') }}">
                        <i class="bi bi-hospital me-1"></i>Hospitals
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('doctors*') ? 'active' : '' }}" href="{{ route('doctors.index') }}">
                        <i class="bi bi-person-badge me-1"></i>Doctors
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('centres*') ? 'active' : '' }}" href="{{ route('centres.index') }}">
                        <i class="bi bi-building-add me-1"></i>Medical Centres
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('clinics*') ? 'active' : '' }}" href="{{ route('clinics.index') }}">
                        <i class="bi bi-shop me-1"></i>Clinics
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('ambulances*') ? 'active' : '' }}" href="{{ route('ambulances.index') }}">
                        <i class="bi bi-truck me-1"></i>Ambulances
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('near-me') ? 'active' : '' }}" href="{{ route('near-me') }}">
                        <i class="bi bi-geo-alt me-1"></i>Near Me
                    </a>
                </li>
            </ul>
            <a href="tel:999" class="btn btn-emergency ms-2">
                <i class="bi bi-telephone-fill me-1"></i>Emergency: 999
            </a>
        </div>
    </div>
</nav>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show mb-0 rounded-0" role="alert">
    <div class="container">{{ session('success') }}</div>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@yield('content')

<footer class="py-5 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <h5 class="text-white fw-bold"><i class="bi bi-hospital me-2"></i>HealthCare</h5>
                <p>Connecting patients with the best hospitals, doctors, and medical services across the country.</p>
            </div>
            <div class="col-lg-2">
                <h6 class="text-white fw-semibold mb-3">Quick Links</h6>
                <ul class="list-unstyled">
                    <li class="mb-1"><a href="{{ route('hospitals.index') }}">Hospitals</a></li>
                    <li class="mb-1"><a href="{{ route('doctors.index') }}">Doctors</a></li>
                    <li class="mb-1"><a href="{{ route('centres.index') }}">Medical Centres</a></li>
                    <li class="mb-1"><a href="{{ route('clinics.index') }}">Clinics</a></li>
                    <li class="mb-1"><a href="{{ route('ambulances.index') }}">Ambulances</a></li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h6 class="text-white fw-semibold mb-3">Emergency Contacts</h6>
                <p class="mb-1"><i class="bi bi-telephone-fill text-danger me-2"></i>Emergency: <strong class="text-white">999</strong></p>
                <p class="mb-1"><i class="bi bi-telephone text-primary me-2"></i>Ambulance: <strong class="text-white">191</strong></p>
                <p><i class="bi bi-geo-alt me-2"></i><a href="{{ route('near-me') }}">Find Near Me</a></p>
            </div>
            <div class="col-lg-3">
                <h6 class="text-white fw-semibold mb-3">Services</h6>
                <p class="small">24/7 Emergency Services | Online Consultation | Doctor Directory | Hospital Finder | Ambulance Booking</p>
            </div>
        </div>
        <hr class="border-secondary my-4">
        <p class="text-center mb-0 small">&copy; {{ date('Y') }} HealthCare Management System. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
