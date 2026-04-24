@extends('layouts.admin')
@section('title', 'Doctors')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0"><i class="bi bi-person-badge me-2 text-success"></i>Doctors</h5>
    <a href="{{ route('admin.doctors.create') }}" class="btn btn-success btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Add Doctor
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Specialization</th>
                    <th>Experience</th>
                    <th>Availability</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($doctors as $doctor)
                <tr>
                    <td class="text-muted small">{{ $doctor->id }}</td>
                    <td class="fw-semibold">{{ $doctor->name }}</td>
                    <td>{{ $doctor->specialization }}</td>
                    <td>{{ $doctor->experience_years }} yrs</td>
                    <td>
                        <span class="badge {{ $doctor->getAvailabilityBadgeClass() }}">
                            {{ ucfirst($doctor->availability_status) }}
                        </span>
                    </td>
                    <td>
                        @if($doctor->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('admin.doctors.edit', $doctor) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.doctors.destroy', $doctor) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Delete this doctor?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No doctors found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($doctors->hasPages())
    <div class="card-footer bg-white">{{ $doctors->links() }}</div>
    @endif
</div>
@endsection
