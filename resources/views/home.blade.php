@extends('layouts.app')

@section('title', 'Home - Hospital Management System')

@section('content')

{{-- Hero --}}
<section class="hero-section">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-3">Your Health, Our Priority</h1>
        <p class="lead mb-4">Find hospitals, doctors, clinics, ambulances and medical centres near you.</p>
        <form action="{{ route('hospitals.index') }}" method="GET" class="d-flex justify-content-center gap-2 flex-wrap">
            <input type="text" name="search" class="form-control w-auto" placeholder="Search hospitals, doctors..." style="min-width:280px">
            <button class="btn btn-light fw-semibold px-4"><i class="bi bi-search me-1"></i>Search</button>
        </form>
    </div>
</section>

{{-- Stats --}}
<section class="bg-white py-4 shadow-sm">
    <div class="container">
        <div class="row text-center g-3">
            <div class="col-6 col-md-3">
                <div class="stat-card bg-primary bg-opacity-10 rounded-3">
                    <i class="bi bi-hospital fs-2 text-primary"></i>
                    <h3 class="fw-bold text-primary mb-0">{{ $stats['hospitals'] }}</h3>
                    <small class="text-muted">Hospitals</small>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card bg-success bg-opacity-10 rounded-3">
                    <i class="bi bi-person-badge fs-2 text-success"></i>
                    <h3 class="fw-bold text-success mb-0">{{ $stats['doctors'] }}</h3>
                    <small class="text-muted">Doctors</small>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card bg-warning bg-opacity-10 rounded-3">
                    <i class="bi bi-shop fs-2 text-warning"></i>
                    <h3 class="fw-bold text-warning mb-0">{{ $stats['clinics'] }}</h3>
                    <small class="text-muted">Clinics</small>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card bg-danger bg-opacity-10 rounded-3">
                    <i class="bi bi-truck fs-2 text-danger"></i>
                    <h3 class="fw-bold text-danger mb-0">{{ $stats['ambulances'] }}</h3>
                    <small class="text-muted">Ambulances</small>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Quick Access --}}
<section class="py-5">
    <div class="container">
        <h2 class="section-title mb-4">Quick Access</h2>
        <div class="row g-3">
            <div class="col-6 col-md-2">
                <a href="{{ route('hospitals.index') }}" class="card text-center p-3 text-decoration-none h-100">
                    <i class="bi bi-hospital fs-2 text-primary mb-2"></i>
                    <span class="fw-semibold">Hospitals</span>
                </a>
            </div>
            <div class="col-6 col-md-2">
                <a href="{{ route('doctors.index') }}" class="card text-center p-3 text-decoration-none h-100">
                    <i class="bi bi-person-badge fs-2 text-success mb-2"></i>
                    <span class="fw-semibold">Doctors</span>
                </a>
            </div>
            <div class="col-6 col-md-2">
                <a href="{{ route('centres.index') }}" class="card text-center p-3 text-decoration-none h-100">
                    <i class="bi bi-building-add fs-2 text-info mb-2"></i>
                    <span class="fw-semibold">Centres</span>
                </a>
            </div>
            <div class="col-6 col-md-2">
                <a href="{{ route('clinics.index') }}" class="card text-center p-3 text-decoration-none h-100">
                    <i class="bi bi-shop fs-2 text-warning mb-2"></i>
                    <span class="fw-semibold">Clinics</span>
                </a>
            </div>
            <div class="col-6 col-md-2">
                <a href="{{ route('ambulances.index') }}" class="card text-center p-3 text-decoration-none h-100">
                    <i class="bi bi-truck fs-2 text-danger mb-2"></i>
                    <span class="fw-semibold">Ambulances</span>
                </a>
            </div>
            <div class="col-6 col-md-2">
                <a href="{{ route('near-me') }}" class="card text-center p-3 text-decoration-none h-100">
                    <i class="bi bi-geo-alt fs-2 text-secondary mb-2"></i>
                    <span class="fw-semibold">Near Me</span>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Featured Hospitals --}}
<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title mb-0">Featured Hospitals</h2>
            <a href="{{ route('hospitals.index') }}" class="btn btn-outline-primary btn-sm">View All</a>
        </div>
        <div class="row g-4">
            @forelse($hospitals as $hospital)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">
                            <i class="bi bi-hospital text-primary me-2"></i>{{ $hospital->name }}
                        </h5>
                        <p class="text-muted small mb-1"><i class="bi bi-geo-alt me-1"></i>{{ $hospital->address }}, {{ $hospital->city }}</p>
                        <p class="text-muted small mb-3"><i class="bi bi-telephone me-1"></i>{{ $hospital->phone }}</p>
                        <p class="small mb-3">{{ Str::limit($hospital->description, 80) }}</p>
                        <div class="d-flex gap-2 flex-wrap">
                            <a href="tel:{{ $hospital->emergency_phone }}" class="btn btn-emergency btn-sm flex-fill">
                                <i class="bi bi-telephone-fill me-1"></i>Emergency
                            </a>
                            <a href="tel:{{ $hospital->call_centre_phone }}" class="btn btn-callcentre btn-sm flex-fill">
                                <i class="bi bi-headset me-1"></i>Call Centre
                            </a>
                            <a href="{{ $hospital->getDirectionsUrl() }}" target="_blank" class="btn map-btn btn-sm flex-fill">
                                <i class="bi bi-map me-1"></i>Directions
                            </a>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent">
                        <a href="{{ route('hospitals.show', $hospital->slug) }}" class="btn btn-outline-primary btn-sm w-100">View Details</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center text-muted py-5">No hospitals found.</div>
            @endforelse
        </div>
    </div>
</section>

{{-- Available Doctors --}}
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title mb-0">Available Doctors</h2>
            <a href="{{ route('doctors.index') }}" class="btn btn-outline-success btn-sm">View All</a>
        </div>
        <div class="row g-4">
            @forelse($doctors as $doctor)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body d-flex gap-3">
                        <div class="flex-shrink-0">
                            <div class="rounded-circle bg-success bg-opacity-10 d-flex align-items-center justify-content-center" style="width:60px;height:60px">
                                <i class="bi bi-person-badge fs-3 text-success"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="fw-bold mb-1">{{ $doctor->name }}</h6>
                            <p class="text-primary small mb-1">{{ $doctor->specialization }}</p>
                            <p class="text-muted small mb-1">{{ $doctor->qualification }}</p>
                            <span class="badge {{ $doctor->getAvailabilityBadgeClass() }} small">
                                {{ ucfirst($doctor->availability_status) }}
                            </span>
                            @if($doctor->consultation_fee)
                            <p class="text-muted small mt-1 mb-0">Fee: {{ number_format($doctor->consultation_fee) }} Ks</p>
                            @endif
                        </div>
                    </div>
                    <div class="card-footer bg-transparent">
                        <a href="{{ route('doctors.show', $doctor->slug) }}" class="btn btn-outline-success btn-sm w-100">View Profile</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center text-muted py-5">No doctors available.</div>
            @endforelse
        </div>
    </div>
</section>

{{-- Medical Centres --}}
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title mb-0">Available Centres</h2>
            <a href="{{ route('centres.index') }}" class="btn btn-outline-info btn-sm">View All</a>
        </div>
        <div class="row g-4">
            @forelse($centres as $centre)
            <div class="col-md-6 col-lg-3">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-building-add fs-2 text-info mb-2 d-block"></i>
                        <h6 class="fw-bold">{{ $centre->name }}</h6>
                        <span class="badge bg-info text-dark mb-2">{{ ucfirst($centre->type) }}</span>
                        <p class="small text-muted mb-1"><i class="bi bi-geo-alt me-1"></i>{{ $centre->city }}</p>
                        <p class="small text-muted mb-2"><i class="bi bi-telephone me-1"></i>{{ $centre->phone }}</p>
                        <a href="tel:{{ $centre->phone }}" class="btn btn-info text-white btn-sm w-100">
                            <i class="bi bi-telephone-fill me-1"></i>Call
                        </a>
                    </div>
                    <div class="card-footer bg-transparent">
                        <a href="{{ route('centres.show', $centre->slug) }}" class="btn btn-outline-info btn-sm w-100">View Details</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center text-muted py-5">No centres available.</div>
            @endforelse
        </div>
    </div>
</section>

{{-- Ambulances --}}
<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title mb-0">Available Ambulances</h2>
            <a href="{{ route('ambulances.index') }}" class="btn btn-outline-danger btn-sm">View All</a>
        </div>
        <div class="row g-4">
            @forelse($ambulances as $ambulance)
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 ambulance-card {{ $ambulance->availability_status }}">
                    <div class="card-body text-center">
                        <i class="bi bi-truck fs-2 text-danger mb-2 d-block"></i>
                        <h6 class="fw-bold">{{ $ambulance->service_name }}</h6>
                        <span class="badge {{ $ambulance->getStatusBadgeClass() }} mb-2">
                            {{ ucfirst($ambulance->availability_status) }}
                        </span>
                        <p class="small text-muted mb-1">{{ $ambulance->city }}</p>
                        <p class="small text-muted mb-2">{{ ucfirst($ambulance->vehicle_type) }} Unit</p>
                        <a href="tel:{{ $ambulance->contact_number }}" class="btn btn-emergency btn-sm w-100">
                            <i class="bi bi-telephone-fill me-1"></i>{{ $ambulance->contact_number }}
                        </a>
                    </div>
                    <div class="card-footer bg-transparent">
                        <a href="{{ route('ambulances.show', $ambulance) }}" class="btn btn-outline-danger btn-sm w-100">View Details</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center text-muted py-5">No ambulances available.</div>
            @endforelse
        </div>
    </div>
</section>

@endsection
