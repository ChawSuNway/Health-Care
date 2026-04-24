@extends('layouts.app')

@section('title', 'Doctors')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="section-title mb-0">Doctors</h2>
        <span class="text-muted">{{ $doctors->total() }} doctors found</span>
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('doctors.index') }}" class="card p-3 mb-4">
        <div class="row g-2">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control" placeholder="Search by name or specialization..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="specialization" class="form-select">
                    <option value="">All Specializations</option>
                    @foreach($specializations as $spec)
                    <option value="{{ $spec }}" {{ request('specialization') == $spec ? 'selected' : '' }}>{{ $spec }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="hospital" class="form-select">
                    <option value="">All Hospitals</option>
                    @foreach($hospitals as $id => $name)
                    <option value="{{ $id }}" {{ request('hospital') == $id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="availability" class="form-select">
                    <option value="">All Status</option>
                    <option value="available" {{ request('availability') == 'available' ? 'selected' : '' }}>Available</option>
                    <option value="busy" {{ request('availability') == 'busy' ? 'selected' : '' }}>Busy</option>
                    <option value="unavailable" {{ request('availability') == 'unavailable' ? 'selected' : '' }}>Unavailable</option>
                </select>
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i></button>
            </div>
        </div>
        @if(request()->hasAny(['search','specialization','hospital','availability']))
        <div class="mt-2">
            <a href="{{ route('doctors.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-x me-1"></i>Clear Filters
            </a>
        </div>
        @endif
    </form>

    @if($doctors->isEmpty())
    <div class="text-center py-5 text-muted">
        <i class="bi bi-person-badge fs-1 d-block mb-3"></i>
        <h5>No doctors found</h5>
        <a href="{{ route('doctors.index') }}" class="btn btn-outline-success mt-2">Clear Filters</a>
    </div>
    @else
    <div class="row g-4">
        @foreach($doctors as $doctor)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-circle bg-success bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0" style="width:64px;height:64px">
                            <i class="bi bi-person-badge fs-2 text-success"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0">{{ $doctor->name }}</h5>
                            <p class="text-primary small mb-0">{{ $doctor->specialization }}</p>
                            <span class="badge {{ $doctor->getAvailabilityBadgeClass() }}">{{ ucfirst($doctor->availability_status) }}</span>
                        </div>
                    </div>

                    <p class="text-muted small mb-1"><i class="bi bi-award me-1"></i>{{ $doctor->qualification }}</p>
                    <p class="text-muted small mb-1"><i class="bi bi-clock me-1"></i>{{ $doctor->experience_years }} years experience</p>

                    @if($doctor->available_from && $doctor->available_to)
                    <p class="text-muted small mb-1">
                        <i class="bi bi-calendar me-1"></i>{{ $doctor->available_from }} – {{ $doctor->available_to }}
                    </p>
                    @endif

                    @if($doctor->consultation_fee)
                    <p class="text-success small fw-semibold mb-2">
                        <i class="bi bi-currency-dollar me-1"></i>Consultation: {{ number_format($doctor->consultation_fee) }} Ks
                    </p>
                    @endif

                    @if($doctor->hospitals->isNotEmpty())
                    <p class="text-muted small mb-0">
                        <i class="bi bi-hospital me-1"></i>
                        {{ $doctor->hospitals->pluck('name')->implode(', ') }}
                    </p>
                    @endif
                </div>
                <div class="card-footer bg-transparent d-flex gap-2">
                    <a href="{{ route('doctors.show', $doctor->slug) }}" class="btn btn-outline-primary btn-sm flex-fill">
                        View Profile
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $doctors->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
