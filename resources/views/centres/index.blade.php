@extends('layouts.app')

@section('title', 'Medical Centres')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="section-title mb-0">Medical Centres</h2>
        <span class="text-muted">{{ $centres->total() }} centres found</span>
    </div>

    <form method="GET" action="{{ route('centres.index') }}" class="card p-3 mb-4">
        <div class="row g-2">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Search centres..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="type" class="form-select">
                    <option value="">All Types</option>
                    @foreach($types as $type)
                    <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="city" class="form-select">
                    <option value="">All Cities</option>
                    @foreach($cities as $city)
                    <option value="{{ $city }}" {{ request('city') == $city ? 'selected' : '' }}>{{ $city }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i></button>
            </div>
            <div class="col-md-1">
                <a href="{{ route('centres.index') }}" class="btn btn-outline-secondary w-100"><i class="bi bi-x-lg"></i></a>
            </div>
        </div>
    </form>

    @if($centres->isEmpty())
    <div class="text-center py-5 text-muted">
        <i class="bi bi-building-add fs-1 d-block mb-3"></i>
        <h5>No centres found</h5>
        <a href="{{ route('centres.index') }}" class="btn btn-outline-info mt-2">Clear Filters</a>
    </div>
    @else
    <div class="row g-4">
        @foreach($centres as $centre)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-building-add text-info me-2"></i>{{ $centre->name }}
                        </h5>
                        <span class="badge bg-info text-dark">{{ ucfirst($centre->type) }}</span>
                    </div>
                    <p class="text-muted small mb-1"><i class="bi bi-geo-alt text-danger me-1"></i>{{ $centre->address }}, {{ $centre->city }}</p>
                    <p class="text-muted small mb-2"><i class="bi bi-telephone text-success me-1"></i>{{ $centre->phone }}</p>
                    @if($centre->services)
                    <div class="mb-2">
                        <h6 class="small text-muted fw-semibold text-uppercase mb-1">Services</h6>
                        <p class="small mb-0">{{ Str::limit($centre->services, 100) }}</p>
                    </div>
                    @endif
                </div>
                <div class="card-footer bg-transparent d-flex gap-2">
                    <a href="tel:{{ $centre->phone }}" class="btn btn-outline-success btn-sm flex-fill">
                        <i class="bi bi-telephone me-1"></i>Call
                    </a>
                    @if($centre->latitude && $centre->longitude)
                    <a href="{{ $centre->getDirectionsUrl() }}" target="_blank" class="btn map-btn btn-sm flex-fill">
                        <i class="bi bi-map me-1"></i>Directions
                    </a>
                    @endif
                    <a href="{{ route('centres.show', $centre->slug) }}" class="btn btn-outline-info btn-sm flex-fill">
                        Details
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="mt-4 d-flex justify-content-center">
        {{ $centres->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
