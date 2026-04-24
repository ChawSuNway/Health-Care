@extends('layouts.admin')
@section('title', 'Edit Doctor')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0"><i class="bi bi-pencil me-2 text-success"></i>Edit Doctor</h5>
    <a href="{{ route('admin.doctors.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<div class="card">
    <div class="card-body p-4">
        <form action="{{ route('admin.doctors.update', $doctor) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            @include('admin.doctors._form')
            <div class="mt-4">
                <button type="submit" class="btn btn-success"><i class="bi bi-check-circle me-1"></i>Update Doctor</button>
            </div>
        </form>
    </div>
</div>
@endsection
