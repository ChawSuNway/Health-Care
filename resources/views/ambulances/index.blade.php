@extends('layouts.app')

@section('title', 'Ambulance Services')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="section-title mb-0">Ambulance Services</h2>
        <span class="text-muted">{{ $ambulances->total() }} services found</span>
    </div>

    {{-- Emergency Banner --}}
    <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill fs-4 me-3 flex-shrink-0"></i>
        <div>
            <strong>Life-threatening emergency?</strong> Call <a href="tel:999" class="alert-link">999</a> immediately for fastest response.
        </div>
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('ambulances.index') }}" class="card p-3 mb-4">
        <div class="row g-2">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Search by name or area..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="city" class="form-select">
                    <option value="">All Cities</option>
                    @foreach($cities as $city)
                    <option value="{{ $city }}" {{ request('city') == $city ? 'selected' : '' }}>{{ $city }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Available</option>
                    <option value="busy" {{ request('status') == 'busy' ? 'selected' : '' }}>Busy</option>
                    <option value="offline" {{ request('status') == 'offline' ? 'selected' : '' }}>Offline</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="type" class="form-select">
                    <option value="">All Types</option>
                    <option value="basic" {{ request('type') == 'basic' ? 'selected' : '' }}>Basic</option>
                    <option value="advanced" {{ request('type') == 'advanced' ? 'selected' : '' }}>Advanced</option>
                    <option value="icu" {{ request('type') == 'icu' ? 'selected' : '' }}>ICU</option>
                    <option value="neonatal" {{ request('type') == 'neonatal' ? 'selected' : '' }}>Neonatal</option>
                </select>
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-danger w-100"><i class="bi bi-search"></i></button>
            </div>
        </div>
        @if(request()->hasAny(['search','city','status','type']))
        <div class="mt-2">
            <a href="{{ route('ambulances.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-x me-1"></i>Clear Filters
            </a>
        </div>
        @endif
    </form>

    @if($ambulances->isEmpty())
    <div class="text-center py-5 text-muted">
        <i class="bi bi-truck fs-1 d-block mb-3"></i>
        <h5>No ambulance services found</h5>
        <a href="{{ route('ambulances.index') }}" class="btn btn-outline-danger mt-2">Clear Filters</a>
    </div>
    @else
    <div class="row g-4">
        @foreach($ambulances as $ambulance)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 ambulance-card {{ $ambulance->availability_status }}">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-truck text-danger me-2"></i>{{ $ambulance->service_name }}
                        </h5>
                        <span class="badge {{ $ambulance->getStatusBadgeClass() }}">
                            {{ ucfirst($ambulance->availability_status) }}
                        </span>
                    </div>

                    <p class="text-muted small mb-1"><i class="bi bi-geo-alt me-1 text-danger"></i>{{ $ambulance->city }}</p>
                    <p class="text-muted small mb-1"><i class="bi bi-map me-1"></i>{{ Str::limit($ambulance->coverage_area, 60) }}</p>
                    <span class="badge bg-secondary mb-2">{{ ucfirst($ambulance->vehicle_type) }} Unit</span>

                    @if($ambulance->description)
                    <p class="small text-secondary mb-3">{{ Str::limit($ambulance->description, 80) }}</p>
                    @endif

                    <div class="d-grid gap-2">
                        <a href="tel:{{ $ambulance->contact_number }}" class="btn btn-emergency btn-sm">
                            <i class="bi bi-telephone-fill me-1"></i>Call: {{ $ambulance->contact_number }}
                        </a>
                        @if($ambulance->emergency_number)
                        <a href="tel:{{ $ambulance->emergency_number }}" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-exclamation-triangle me-1"></i>Emergency: {{ $ambulance->emergency_number }}
                        </a>
                        @endif
                    </div>
                </div>
                <div class="card-footer bg-transparent d-flex gap-2">
                    <a href="{{ $ambulance->getDirectionsUrl() }}" target="_blank" class="btn map-btn btn-sm flex-fill">
                        <i class="bi bi-map me-1"></i>Directions
                    </a>
                    <a href="{{ route('ambulances.show', $ambulance) }}" class="btn btn-outline-danger btn-sm flex-fill">
                        View Details
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $ambulances->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
