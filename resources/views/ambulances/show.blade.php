@extends('layouts.app')

@section('title', $ambulance->service_name)

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('ambulances.index') }}">Ambulances</a></li>
            <li class="breadcrumb-item active">{{ $ambulance->service_name }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h2 class="fw-bold">
                            <i class="bi bi-truck text-danger me-2"></i>{{ $ambulance->service_name }}
                        </h2>
                        <span class="badge {{ $ambulance->getStatusBadgeClass() }} fs-6">
                            {{ ucfirst($ambulance->availability_status) }}
                        </span>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <h6 class="text-muted small fw-semibold text-uppercase">City</h6>
                            <p class="mb-0 fw-semibold">{{ $ambulance->city }}</p>
                        </div>
                        <div class="col-sm-6">
                            <h6 class="text-muted small fw-semibold text-uppercase">Vehicle Type</h6>
                            <p class="mb-0 fw-semibold">{{ ucfirst($ambulance->vehicle_type) }} Unit</p>
                        </div>
                        <div class="col-12">
                            <h6 class="text-muted small fw-semibold text-uppercase">Coverage Area</h6>
                            <p class="mb-0">{{ $ambulance->coverage_area }}</p>
                        </div>
                    </div>

                    @if($ambulance->description)
                    <hr>
                    <p class="text-secondary">{{ $ambulance->description }}</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header bg-danger text-white fw-bold">
                    <i class="bi bi-telephone-fill me-2"></i>Contact Now
                </div>
                <div class="card-body d-grid gap-2">
                    <a href="tel:{{ $ambulance->contact_number }}" class="btn btn-emergency btn-lg">
                        <i class="bi bi-telephone-fill me-2"></i>{{ $ambulance->contact_number }}
                    </a>
                    @if($ambulance->emergency_number)
                    <a href="tel:{{ $ambulance->emergency_number }}" class="btn btn-outline-danger btn-lg">
                        <i class="bi bi-exclamation-triangle me-2"></i>{{ $ambulance->emergency_number }}
                    </a>
                    @endif
                    <a href="{{ $ambulance->getDirectionsUrl() }}" target="_blank" class="btn map-btn btn-lg">
                        <i class="bi bi-map me-2"></i>Get Directions
                    </a>
                </div>
            </div>

            @if($ambulance->latitude && $ambulance->longitude)
            <div class="card">
                <div class="card-header bg-white fw-bold"><i class="bi bi-map text-primary me-2"></i>Location</div>
                <div class="card-body p-0">
                    <iframe src="https://maps.google.com/maps?q={{ $ambulance->latitude }},{{ $ambulance->longitude }}&z=14&output=embed"
                        width="100%" height="200" style="border:0;" allowfullscreen loading="lazy"></iframe>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
