@extends('layouts.admin')
@section('title', 'Ambulances')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0"><i class="bi bi-truck me-2 text-danger"></i>Ambulances</h5>
    <a href="{{ route('admin.ambulances.create') }}" class="btn btn-danger btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Add Ambulance
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Service Name</th>
                    <th>City</th>
                    <th>Contact</th>
                    <th>Vehicle Type</th>
                    <th>Availability</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ambulances as $ambulance)
                <tr>
                    <td class="text-muted small">{{ $ambulance->id }}</td>
                    <td class="fw-semibold">{{ $ambulance->service_name }}</td>
                    <td>{{ $ambulance->city }}</td>
                    <td>{{ $ambulance->contact_number }}</td>
                    <td><span class="badge bg-secondary">{{ ucfirst($ambulance->vehicle_type) }}</span></td>
                    <td>
                        @php
                            $badgeClass = match($ambulance->availability_status) {
                                'available' => 'bg-success',
                                'busy' => 'bg-warning text-dark',
                                default => 'bg-danger',
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }}">{{ ucfirst($ambulance->availability_status) }}</span>
                    </td>
                    <td>
                        @if($ambulance->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('admin.ambulances.edit', $ambulance) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.ambulances.destroy', $ambulance) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Delete this ambulance?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">No ambulances found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($ambulances->hasPages())
    <div class="card-footer bg-white">{{ $ambulances->links() }}</div>
    @endif
</div>
@endsection
