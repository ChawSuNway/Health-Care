@extends('layouts.app')

@section('title', $hospital->name)

@section('content')
<div class="container py-5">

    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('hospitals.index') }}">Hospitals</a></li>
            <li class="breadcrumb-item active">{{ $hospital->name }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        {{-- Main Info --}}
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="fw-bold mb-1"><i class="bi bi-hospital text-primary me-2"></i>{{ $hospital->name }}</h2>
                    <p class="text-muted mb-3">
                        <i class="bi bi-geo-alt text-danger me-1"></i>{{ $hospital->address }}, {{ $hospital->city }}
                        @if($hospital->state), {{ $hospital->state }}@endif
                    </p>

                    @if($hospital->description)
                    <p class="text-secondary">{{ $hospital->description }}</p>
                    @endif

                    <hr>

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <h6 class="text-muted small fw-semibold text-uppercase">Phone</h6>
                            <p class="mb-0"><a href="tel:{{ $hospital->phone }}">{{ $hospital->phone }}</a></p>
                        </div>
                        @if($hospital->email)
                        <div class="col-sm-6">
                            <h6 class="text-muted small fw-semibold text-uppercase">Email</h6>
                            <p class="mb-0"><a href="mailto:{{ $hospital->email }}">{{ $hospital->email }}</a></p>
                        </div>
                        @endif
                        @if($hospital->website)
                        <div class="col-sm-6">
                            <h6 class="text-muted small fw-semibold text-uppercase">Website</h6>
                            <p class="mb-0"><a href="{{ $hospital->website }}" target="_blank">{{ $hospital->website }}</a></p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Doctors --}}
            <div class="card">
                <div class="card-header bg-white fw-bold">
                    <i class="bi bi-person-badge text-success me-2"></i>Associated Doctors ({{ $hospital->doctors->count() }})
                </div>
                <div class="card-body">
                    @if($hospital->doctors->isEmpty())
                    <p class="text-muted text-center py-3">No doctors listed for this hospital.</p>
                    @else
                    <div class="row g-3">
                        @foreach($hospital->doctors as $doctor)
                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-3 p-3 border rounded-3">
                                <div class="rounded-circle bg-success bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0" style="width:48px;height:48px">
                                    <i class="bi bi-person-badge text-success fs-5"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-semibold">{{ $doctor->name }}</h6>
                                    <p class="text-primary small mb-0">{{ $doctor->specialization }}</p>
                                    <span class="badge {{ $doctor->getAvailabilityBadgeClass() }} small">{{ ucfirst($doctor->availability_status) }}</span>
                                    @if($doctor->pivot->department)
                                    <p class="text-muted small mb-0">Dept: {{ $doctor->pivot->department }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="col-lg-4">
            {{-- Action Buttons --}}
            <div class="card mb-4">
                <div class="card-header bg-danger text-white fw-bold">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Emergency & Contact
                </div>
                <div class="card-body d-grid gap-2">
                    <a href="tel:{{ $hospital->emergency_phone }}" class="btn btn-emergency btn-lg">
                        <i class="bi bi-telephone-fill me-2"></i>Emergency: {{ $hospital->emergency_phone }}
                    </a>
                    <a href="tel:{{ $hospital->call_centre_phone }}" class="btn btn-callcentre btn-lg">
                        <i class="bi bi-headset me-2"></i>Call Centre: {{ $hospital->call_centre_phone }}
                    </a>
                    <a href="{{ $hospital->getDirectionsUrl() }}" target="_blank" class="btn map-btn btn-lg">
                        <i class="bi bi-map me-2"></i>Get Directions
                    </a>
                </div>
            </div>

            {{-- Map --}}
            @if($hospital->latitude && $hospital->longitude)
            <div class="card mb-4">
                <div class="card-header bg-white fw-bold"><i class="bi bi-map text-primary me-2"></i>Location</div>
                <div class="card-body p-0">
                    <iframe
                        src="https://maps.google.com/maps?q={{ $hospital->latitude }},{{ $hospital->longitude }}&z=15&output=embed"
                        width="100%" height="220" style="border:0;" allowfullscreen loading="lazy">
                    </iframe>
                </div>
            </div>
            @endif

            {{-- Quick Info --}}
            <div class="card">
                <div class="card-header bg-white fw-bold"><i class="bi bi-info-circle text-info me-2"></i>Quick Info</div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted">City</span><strong>{{ $hospital->city }}</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted">Doctors</span><strong>{{ $hospital->doctors->count() }}</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted">Status</span>
                        <span class="badge bg-success">Active</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
