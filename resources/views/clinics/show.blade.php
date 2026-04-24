@extends('layouts.app')

@section('title', $clinic->name)

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('clinics.index') }}">Clinics</a></li>
            <li class="breadcrumb-item active">{{ $clinic->name }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <h2 class="fw-bold mb-2">
                        <i class="bi bi-shop text-warning me-2"></i>{{ $clinic->name }}
                    </h2>
                    <p class="text-muted mb-3">
                        <i class="bi bi-geo-alt text-danger me-1"></i>{{ $clinic->address }}, {{ $clinic->city }}
                    </p>
                    <hr>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <h6 class="text-muted small fw-semibold text-uppercase">Phone</h6>
                            <p><a href="tel:{{ $clinic->phone }}">{{ $clinic->phone }}</a></p>
                        </div>
                        @if($clinic->email)
                        <div class="col-sm-6">
                            <h6 class="text-muted small fw-semibold text-uppercase">Email</h6>
                            <p><a href="mailto:{{ $clinic->email }}">{{ $clinic->email }}</a></p>
                        </div>
                        @endif
                        @if($clinic->opening_hours)
                        <div class="col-sm-6">
                            <h6 class="text-muted small fw-semibold text-uppercase">Opening Hours</h6>
                            <p class="mb-0"><i class="bi bi-clock text-info me-1"></i>{{ $clinic->opening_hours }}</p>
                        </div>
                        @endif
                    </div>
                    <hr>
                    <h5 class="fw-bold mb-3">Services Offered</h5>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach(explode(',', $clinic->services_offered) as $service)
                        <span class="badge bg-warning bg-opacity-20 text-dark border border-warning px-3 py-2">
                            <i class="bi bi-check-circle text-success me-1"></i>{{ trim($service) }}
                        </span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header bg-white fw-bold"><i class="bi bi-telephone me-2 text-warning"></i>Contact</div>
                <div class="card-body d-grid gap-2">
                    <a href="tel:{{ $clinic->phone }}" class="btn btn-success btn-lg">
                        <i class="bi bi-telephone-fill me-2"></i>{{ $clinic->phone }}
                    </a>
                    @if($clinic->latitude && $clinic->longitude)
                    <a href="{{ $clinic->getDirectionsUrl() }}" target="_blank" class="btn map-btn btn-lg">
                        <i class="bi bi-map me-2"></i>Get Directions
                    </a>
                    @endif
                </div>
            </div>

            @if($clinic->latitude && $clinic->longitude)
            <div class="card">
                <div class="card-header bg-white fw-bold"><i class="bi bi-map text-primary me-2"></i>Location</div>
                <div class="card-body p-0">
                    <iframe src="https://maps.google.com/maps?q={{ $clinic->latitude }},{{ $clinic->longitude }}&z=15&output=embed"
                        width="100%" height="200" style="border:0;" allowfullscreen loading="lazy"></iframe>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
