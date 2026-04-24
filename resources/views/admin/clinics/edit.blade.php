@extends('layouts.admin')
@section('title', 'Edit Clinic')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0"><i class="bi bi-pencil me-2 text-info"></i>Edit Clinic</h5>
    <a href="{{ route('admin.clinics.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<div class="card">
    <div class="card-body p-4">
        <form action="{{ route('admin.clinics.update', $clinic) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            @include('admin.clinics._form')
            <div class="mt-4">
                <button type="submit" class="btn btn-info text-white"><i class="bi bi-check-circle me-1"></i>Update Clinic</button>
            </div>
        </form>
    </div>
</div>
@endsection
