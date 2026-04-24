@extends('layouts.app')

@section('title', 'Clinics')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="section-title mb-0">Clinics</h2>
        <span class="text-muted">{{ $clinics->total() }} clinics found</span>
    </div>

    <form method="GET" action="{{ route('clinics.index') }}" class="card p-3 mb-4">
        <div class="row g-2">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Search by name, city or services..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <select name="city" class="form-select">
                    <option value="">All Cities</option>
                    @foreach($cities as $city)
                    <option value="{{ $city }}" {{ request('city') == $city ? 'selected' : '' }}>{{ $city }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-warning w-100 text-dark fw-semibold"><i class="bi bi-search me-1"></i>Search</button>
            </div>
            <div class="col-md-1">
                <a href="{{ route('clinics.index') }}" class="btn btn-outline-secondary w-100"><i class="bi bi-x-lg"></i></a>
            </div>
        </div>
    </form>

    @if($clinics->isEmpty())
    <div class="text-center py-5 text-muted">
        <i class="bi bi-shop fs-1 d-block mb-3"></i>
        <h5>No clinics found</h5>
        <a href="{{ route('clinics.index') }}" class="btn btn-outline-warning mt-2">Clear Filters</a>
    </div>
    @else
    <div class="row g-4">
        @foreach($clinics as $clinic)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-1">
                        <i class="bi bi-shop text-warning me-2"></i>{{ $clinic->name }}
                    </h5>
                    <p class="text-muted small mb-1">
                        <i class="bi bi-geo-alt text-danger me-1"></i>{{ $clinic->address }}, {{ $clinic->city }}
                    </p>
                    <p class="text-muted small mb-1">
                        <i class="bi bi-telephone text-success me-1"></i>{{ $clinic->phone }}
                    </p>
                    @if($clinic->opening_hours)
                    <p class="text-muted small mb-2">
                        <i class="bi bi-clock me-1 text-info"></i>{{ $clinic->opening_hours }}
                    </p>
                    @endif
                    <div class="mb-2">
                        <h6 class="small text-muted fw-semibold text-uppercase mb-1">Services</h6>
                        <p class="small mb-0">{{ Str::limit($clinic->services_offered, 100) }}</p>
                    </div>
                </div>
                <div class="card-footer bg-transparent d-flex gap-2">
                    <a href="tel:{{ $clinic->phone }}" class="btn btn-outline-success btn-sm flex-fill">
                        <i class="bi bi-telephone me-1"></i>Call
                    </a>
                    @if($clinic->latitude && $clinic->longitude)
                    <a href="{{ $clinic->getDirectionsUrl() }}" target="_blank" class="btn map-btn btn-sm flex-fill">
                        <i class="bi bi-map me-1"></i>Directions
                    </a>
                    @endif
                    <a href="{{ route('clinics.show', $clinic->slug) }}" class="btn btn-outline-warning btn-sm flex-fill">
                        Details
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $clinics->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
