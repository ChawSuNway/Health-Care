@extends('layouts.app')

@section('title', $centre->name)

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('centres.index') }}">Centres</a></li>
            <li class="breadcrumb-item active">{{ $centre->name }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h2 class="fw-bold"><i class="bi bi-building-add text-info me-2"></i>{{ $centre->name }}</h2>
                        <span class="badge bg-info text-dark fs-6">{{ ucfirst($centre->type) }}</span>
                    </div>
                    <p class="text-muted mb-3">
                        <i class="bi bi-geo-alt text-danger me-1"></i>{{ $centre->address }}, {{ $centre->city }}
                    </p>
                    <hr>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <h6 class="text-muted small fw-semibold text-uppercase">Phone</h6>
                            <p><a href="tel:{{ $centre->phone }}">{{ $centre->phone }}</a></p>
                        </div>
                        @if($centre->email)
                        <div class="col-sm-6">
                            <h6 class="text-muted small fw-semibold text-uppercase">Email</h6>
                            <p><a href="mailto:{{ $centre->email }}">{{ $centre->email }}</a></p>
                        </div>
                        @endif
                    </div>
                    @if($centre->services)
                    <hr>
                    <h5 class="fw-bold mb-3">Services Offered</h5>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach(explode(',', $centre->services) as $service)
                        <span class="badge bg-info bg-opacity-10 text-info border border-info px-3 py-2">
                            <i class="bi bi-check-circle me-1"></i>{{ trim($service) }}
                        </span>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header bg-white fw-bold"><i class="bi bi-telephone me-2 text-info"></i>Contact</div>
                <div class="card-body d-grid gap-2">
                    <a href="tel:{{ $centre->phone }}" class="btn btn-info text-white btn-lg">
                        <i class="bi bi-telephone-fill me-2"></i>{{ $centre->phone }}
                    </a>
                    @if($centre->latitude && $centre->longitude)
                    <a href="{{ $centre->getDirectionsUrl() }}" target="_blank" class="btn map-btn btn-lg">
                        <i class="bi bi-map me-2"></i>Get Directions
                    </a>
                    @endif
                </div>
            </div>

            @if($centre->latitude && $centre->longitude)
            <div class="card">
                <div class="card-header bg-white fw-bold"><i class="bi bi-map text-primary me-2"></i>Location</div>
                <div class="card-body p-0">
                    <iframe src="https://maps.google.com/maps?q={{ $centre->latitude }},{{ $centre->longitude }}&z=15&output=embed"
                        width="100%" height="200" style="border:0;" allowfullscreen loading="lazy"></iframe>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
