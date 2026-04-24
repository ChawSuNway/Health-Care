@extends('layouts.admin')
@section('title', 'Add Medical Centre')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0"><i class="bi bi-plus-circle me-2 text-warning"></i>Add Medical Centre</h5>
    <a href="{{ route('admin.centres.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<div class="card">
    <div class="card-body p-4">
        <form action="{{ route('admin.centres.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.centres._form')
            <div class="mt-4">
                <button type="submit" class="btn btn-warning"><i class="bi bi-check-circle me-1"></i>Create Medical Centre</button>
            </div>
        </form>
    </div>
</div>
@endsection
