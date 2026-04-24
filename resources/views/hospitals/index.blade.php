@extends('layouts.app')

@section('title', 'Hospitals')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="section-title mb-0">Hospitals</h2>
        <span class="text-muted">{{ $hospitals->total() }} hospitals found</span>
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('hospitals.index') }}" class="card p-3 mb-4">
        <div class="row g-2">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Search by name, city, address..." value="{{ request('search') }}">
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
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-1"></i>Filter</button>
            </div>
            <div class="col-md-1">
                <a href="{{ route('hospitals.index') }}" class="btn btn-outline-secondary w-100" title="Reset"><i class="bi bi-x-lg"></i></a>
            </div>
        </div>
    </form>

    {{-- Results --}}
    @if($hospitals->isEmpty())
    <div class="text-center py-5 text-muted">
        <i class="bi bi-hospital fs-1 d-block mb-3"></i>
        <h5>No hospitals found</h5>
        <a href="{{ route('hospitals.index') }}" class="btn btn-outline-primary mt-2">Clear Filters</a>
    </div>
    @else
    <div class="row g-4">
        @foreach($hospitals as $hospital)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title fw-bold">
                        <i class="bi bi-hospital text-primary me-2"></i>{{ $hospital->name }}
                    </h5>
                    <p class="text-muted small mb-1">
                        <i class="bi bi-geo-alt me-1 text-danger"></i>{{ $hospital->address }}, {{ $hospital->city }}
                        @if($hospital->state), {{ $hospital->state }}@endif
                    </p>
                    <p class="text-muted small mb-1">
                        <i class="bi bi-telephone me-1 text-success"></i>{{ $hospital->phone }}
                    </p>
                    @if($hospital->email)
                    <p class="text-muted small mb-2">
                        <i class="bi bi-envelope me-1 text-info"></i>{{ $hospital->email }}
                    </p>
                    @endif
                    @if($hospital->description)
                    <p class="small text-secondary mb-3">{{ Str::limit($hospital->description, 100) }}</p>
                    @endif
                    <div class="d-flex align-items-center gap-1 mb-3">
                        <span class="badge bg-info text-dark">{{ $hospital->doctors->count() }} Doctors</span>
                        <span class="badge bg-success">Active</span>
                    </div>
                    <div class="row g-1">
                        <div class="col-6">
                            <a href="tel:{{ $hospital->emergency_phone }}" class="btn btn-emergency btn-sm w-100">
                                <i class="bi bi-telephone-fill me-1"></i>Emergency
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="tel:{{ $hospital->call_centre_phone }}" class="btn btn-callcentre btn-sm w-100">
                                <i class="bi bi-headset me-1"></i>Call Centre
                            </a>
                        </div>
                        <div class="col-12 mt-1">
                            <a href="{{ $hospital->getDirectionsUrl() }}" target="_blank" class="btn map-btn btn-sm w-100">
                                <i class="bi bi-map me-1"></i>Get Directions
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent">
                    <a href="{{ route('hospitals.show', $hospital->slug) }}" class="btn btn-outline-primary btn-sm w-100">
                        View Full Details
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $hospitals->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
