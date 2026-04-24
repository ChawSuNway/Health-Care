@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl">
        <div class="card stat-card bg-primary text-white p-3">
            <div class="d-flex align-items-center gap-3">
                <i class="bi bi-hospital fs-2 opacity-75"></i>
                <div>
                    <div class="fs-4 fw-bold">{{ $hospitalCount }}</div>
                    <div class="small opacity-75">Hospitals</div>
                </div>
            </div>
            <a href="{{ route('admin.hospitals.index') }}" class="stretched-link"></a>
        </div>
    </div>
    <div class="col-sm-6 col-xl">
        <div class="card stat-card bg-success text-white p-3">
            <div class="d-flex align-items-center gap-3">
                <i class="bi bi-person-badge fs-2 opacity-75"></i>
                <div>
                    <div class="fs-4 fw-bold">{{ $doctorCount }}</div>
                    <div class="small opacity-75">Doctors</div>
                </div>
            </div>
            <a href="{{ route('admin.doctors.index') }}" class="stretched-link"></a>
        </div>
    </div>
    <div class="col-sm-6 col-xl">
        <div class="card stat-card bg-info text-white p-3">
            <div class="d-flex align-items-center gap-3">
                <i class="bi bi-shop fs-2 opacity-75"></i>
                <div>
                    <div class="fs-4 fw-bold">{{ $clinicCount }}</div>
                    <div class="small opacity-75">Clinics</div>
                </div>
            </div>
            <a href="{{ route('admin.clinics.index') }}" class="stretched-link"></a>
        </div>
    </div>
    <div class="col-sm-6 col-xl">
        <div class="card stat-card bg-warning text-dark p-3">
            <div class="d-flex align-items-center gap-3">
                <i class="bi bi-building-add fs-2 opacity-75"></i>
                <div>
                    <div class="fs-4 fw-bold">{{ $centreCount }}</div>
                    <div class="small opacity-75">Medical Centres</div>
                </div>
            </div>
            <a href="{{ route('admin.centres.index') }}" class="stretched-link"></a>
        </div>
    </div>
    <div class="col-sm-6 col-xl">
        <div class="card stat-card bg-danger text-white p-3">
            <div class="d-flex align-items-center gap-3">
                <i class="bi bi-truck fs-2 opacity-75"></i>
                <div>
                    <div class="fs-4 fw-bold">{{ $ambulanceCount }}</div>
                    <div class="small opacity-75">Ambulances</div>
                </div>
            </div>
            <a href="{{ route('admin.ambulances.index') }}" class="stretched-link"></a>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white fw-semibold">Quick Actions</div>
            <div class="card-body d-flex flex-wrap gap-2">
                <a href="{{ route('admin.hospitals.create') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-plus-circle me-1"></i>Add Hospital</a>
                <a href="{{ route('admin.doctors.create') }}" class="btn btn-outline-success btn-sm"><i class="bi bi-plus-circle me-1"></i>Add Doctor</a>
                <a href="{{ route('admin.clinics.create') }}" class="btn btn-outline-info btn-sm"><i class="bi bi-plus-circle me-1"></i>Add Clinic</a>
                <a href="{{ route('admin.centres.create') }}" class="btn btn-outline-warning btn-sm"><i class="bi bi-plus-circle me-1"></i>Add Medical Centre</a>
                <a href="{{ route('admin.ambulances.create') }}" class="btn btn-outline-danger btn-sm"><i class="bi bi-plus-circle me-1"></i>Add Ambulance</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white fw-semibold">Manage</div>
            <div class="list-group list-group-flush">
                <a href="{{ route('admin.hospitals.index') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-hospital me-2 text-primary"></i>Hospitals</span>
                    <span class="badge bg-primary rounded-pill">{{ $hospitalCount }}</span>
                </a>
                <a href="{{ route('admin.doctors.index') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-person-badge me-2 text-success"></i>Doctors</span>
                    <span class="badge bg-success rounded-pill">{{ $doctorCount }}</span>
                </a>
                <a href="{{ route('admin.clinics.index') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-shop me-2 text-info"></i>Clinics</span>
                    <span class="badge bg-info rounded-pill">{{ $clinicCount }}</span>
                </a>
                <a href="{{ route('admin.centres.index') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-building-add me-2 text-warning"></i>Medical Centres</span>
                    <span class="badge bg-warning text-dark rounded-pill">{{ $centreCount }}</span>
                </a>
                <a href="{{ route('admin.ambulances.index') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-truck me-2 text-danger"></i>Ambulances</span>
                    <span class="badge bg-danger rounded-pill">{{ $ambulanceCount }}</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
