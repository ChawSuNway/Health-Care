@extends('layouts.admin')
@section('title', 'Medical Centres')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0"><i class="bi bi-building-add me-2 text-warning"></i>Medical Centres</h5>
    <a href="{{ route('admin.centres.create') }}" class="btn btn-warning btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Add Medical Centre
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Type</th>
                    <th>City</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($centres as $centre)
                <tr>
                    <td class="text-muted small">{{ $centre->id }}</td>
                    <td class="fw-semibold">{{ $centre->name }}</td>
                    <td><span class="badge bg-secondary">{{ ucfirst($centre->type) }}</span></td>
                    <td>{{ $centre->city }}</td>
                    <td>{{ $centre->phone }}</td>
                    <td>
                        @if($centre->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('admin.centres.edit', $centre) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.centres.destroy', $centre) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Delete this medical centre?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No medical centres found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($centres->hasPages())
    <div class="card-footer bg-white">{{ $centres->links() }}</div>
    @endif
</div>
@endsection
