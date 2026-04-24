@extends('layouts.app')

@section('title', $doctor->name)

@section('content')
<div class="container py-5">

    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('doctors.index') }}">Doctors</a></li>
            <li class="breadcrumb-item active">{{ $doctor->name }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-4 mb-4">
                        <div class="rounded-circle bg-success bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0" style="width:90px;height:90px">
                            <i class="bi bi-person-badge fs-1 text-success"></i>
                        </div>
                        <div>
                            <h2 class="fw-bold mb-1">{{ $doctor->name }}</h2>
                            <p class="text-primary fs-5 mb-1">{{ $doctor->specialization }}</p>
                            <p class="text-muted mb-1">{{ $doctor->qualification }}</p>
                            <span class="badge {{ $doctor->getAvailabilityBadgeClass() }} fs-6">
                                {{ ucfirst($doctor->availability_status) }}
                            </span>
                        </div>
                    </div>

                    @if($doctor->bio)
                    <p class="text-secondary">{{ $doctor->bio }}</p>
                    <hr>
                    @endif

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <h6 class="text-muted small fw-semibold text-uppercase">Experience</h6>
                            <p class="mb-0 fw-semibold">{{ $doctor->experience_years }} Years</p>
                        </div>
                        @if($doctor->consultation_fee)
                        <div class="col-sm-6">
                            <h6 class="text-muted small fw-semibold text-uppercase">Consultation Fee</h6>
                            <p class="mb-0 fw-semibold text-success">{{ number_format($doctor->consultation_fee) }} Ks</p>
                        </div>
                        @endif
                        @if($doctor->available_from && $doctor->available_to)
                        <div class="col-sm-6">
                            <h6 class="text-muted small fw-semibold text-uppercase">Consultation Hours</h6>
                            <p class="mb-0">{{ $doctor->available_from }} – {{ $doctor->available_to }}</p>
                        </div>
                        @endif
                        @if($doctor->available_days)
                        <div class="col-sm-6">
                            <h6 class="text-muted small fw-semibold text-uppercase">Available Days</h6>
                            <div class="d-flex flex-wrap gap-1">
                                @foreach($doctor->available_days as $day)
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary">{{ $day }}</span>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Associated Hospitals --}}
            <div class="card">
                <div class="card-header bg-white fw-bold">
                    <i class="bi bi-hospital text-primary me-2"></i>Works At ({{ $doctor->hospitals->count() }})
                </div>
                <div class="card-body">
                    @if($doctor->hospitals->isEmpty())
                    <p class="text-muted text-center py-3">Not associated with any hospital.</p>
                    @else
                    <div class="row g-3">
                        @foreach($doctor->hospitals as $hospital)
                        <div class="col-md-6">
                            <div class="p-3 border rounded-3">
                                <h6 class="fw-bold mb-1">{{ $hospital->name }}</h6>
                                <p class="text-muted small mb-1"><i class="bi bi-geo-alt me-1"></i>{{ $hospital->city }}</p>
                                @if($hospital->pivot->department)
                                <p class="text-muted small mb-2">Dept: {{ $hospital->pivot->department }}</p>
                                @endif
                                <a href="{{ route('hospitals.show', $hospital->slug) }}" class="btn btn-outline-primary btn-sm">View Hospital</a>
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
            <div class="card mb-4">
                <div class="card-header bg-white fw-bold"><i class="bi bi-telephone me-2 text-success"></i>Contact</div>
                <div class="card-body d-grid gap-2">
                    @if($doctor->phone)
                    <a href="tel:{{ $doctor->phone }}" class="btn btn-success btn-lg">
                        <i class="bi bi-telephone-fill me-2"></i>{{ $doctor->phone }}
                    </a>
                    @endif
                    @if($doctor->email)
                    <a href="mailto:{{ $doctor->email }}" class="btn btn-outline-secondary">
                        <i class="bi bi-envelope me-2"></i>{{ $doctor->email }}
                    </a>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-white fw-bold"><i class="bi bi-info-circle text-info me-2"></i>Summary</div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted">Specialization</span>
                        <strong class="text-end">{{ $doctor->specialization }}</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted">Experience</span>
                        <strong>{{ $doctor->experience_years }} yrs</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted">Hospitals</span>
                        <strong>{{ $doctor->hospitals->count() }}</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted">Status</span>
                        <span class="badge {{ $doctor->getAvailabilityBadgeClass() }}">{{ ucfirst($doctor->availability_status) }}</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
