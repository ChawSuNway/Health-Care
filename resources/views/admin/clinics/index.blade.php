@extends('layouts.admin')
@section('title', 'Clinics')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0"><i class="bi bi-shop me-2 text-info"></i>Clinics</h5>
    <a href="{{ route('admin.clinics.create') }}" class="btn btn-info btn-sm text-white">
        <i class="bi bi-plus-circle me-1"></i>Add Clinic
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
                @forelse($clinics as $clinic)
                <tr>
                    <td class="text-muted small">{{ $clinic->id }}</td>
                    <td class="fw-semibold">{{ $clinic->name }}</td>
                    <td>{{ $clinic->city }}</td>
                    <td>{{ $clinic->phone }}</td>
                    <td>
                        @if($clinic->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('admin.clinics.edit', $clinic) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.clinics.destroy', $clinic) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Delete this clinic?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No clinics found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($clinics->hasPages())
    <div class="card-footer bg-white">{{ $clinics->links() }}</div>
    @endif
</div>
@endsection
