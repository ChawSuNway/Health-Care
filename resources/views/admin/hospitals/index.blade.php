@extends('layouts.admin')
@section('title', 'Hospitals')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0"><i class="bi bi-hospital me-2 text-primary"></i>Hospitals</h5>
    <a href="{{ route('admin.hospitals.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Add Hospital
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>City</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($hospitals as $hospital)
                <tr>
                    <td class="text-muted small">{{ $hospital->id }}</td>
                    <td class="fw-semibold">{{ $hospital->name }}</td>
                    <td>{{ $hospital->city }}</td>
                    <td>{{ $hospital->phone }}</td>
                    <td>
                        @if($hospital->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('admin.hospitals.edit', $hospital) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.hospitals.destroy', $hospital) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Delete this hospital?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No hospitals found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($hospitals->hasPages())
    <div class="card-footer bg-white">{{ $hospitals->links() }}</div>
    @endif
</div>
@endsection
