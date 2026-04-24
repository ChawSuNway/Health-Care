@extends('layouts.admin')
@section('title', 'Add Ambulance')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0"><i class="bi bi-plus-circle me-2 text-danger"></i>Add Ambulance</h5>
    <a href="{{ route('admin.ambulances.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<div class="card">
    <div class="card-body p-4">
        <form action="{{ route('admin.ambulances.store') }}" method="POST">
            @csrf
            @include('admin.ambulances._form')
            <div class="mt-4">
                <button type="submit" class="btn btn-danger"><i class="bi bi-check-circle me-1"></i>Create Ambulance</button>
            </div>
        </form>
    </div>
</div>
@endsection
