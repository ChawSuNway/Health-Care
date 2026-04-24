@php
    $days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
    $selectedDays = old('available_days', isset($doctor) ? ($doctor->available_days ?? []) : []);
@endphp
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $doctor->name ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Specialization <span class="text-danger">*</span></label>
        <input type="text" name="specialization" class="form-control" value="{{ old('specialization', $doctor->specialization ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Qualification <span class="text-danger">*</span></label>
        <input type="text" name="qualification" class="form-control" value="{{ old('qualification', $doctor->qualification ?? '') }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label fw-semibold">Experience (years) <span class="text-danger">*</span></label>
        <input type="number" name="experience_years" class="form-control" min="0" value="{{ old('experience_years', $doctor->experience_years ?? 0) }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label fw-semibold">Consultation Fee <span class="text-danger">*</span></label>
        <input type="number" step="0.01" name="consultation_fee" class="form-control" min="0" value="{{ old('consultation_fee', $doctor->consultation_fee ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Phone</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $doctor->phone ?? '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $doctor->email ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Availability Status <span class="text-danger">*</span></label>
        <select name="availability_status" class="form-select" required>
            @foreach(['available','busy','unavailable'] as $s)
            <option value="{{ $s }}" {{ old('availability_status', $doctor->availability_status ?? '') === $s ? 'selected' : '' }}>
                {{ ucfirst($s) }}
            </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Available From</label>
        <input type="time" name="available_from" class="form-control" value="{{ old('available_from', $doctor->available_from ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Available To</label>
        <input type="time" name="available_to" class="form-control" value="{{ old('available_to', $doctor->available_to ?? '') }}">
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Available Days</label>
        <div class="d-flex flex-wrap gap-2">
            @foreach($days as $day)
            <div class="form-check form-check-inline">
                <input type="checkbox" name="available_days[]" id="day_{{ $day }}" class="form-check-input"
                    value="{{ $day }}" {{ in_array($day, $selectedDays) ? 'checked' : '' }}>
                <label class="form-check-label" for="day_{{ $day }}">{{ $day }}</label>
            </div>
            @endforeach
        </div>
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Bio</label>
        <textarea name="bio" class="form-control" rows="3">{{ old('bio', $doctor->bio ?? '') }}</textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Image</label>
        <input type="file" name="image" class="form-control" accept="image/*">
        @if(!empty($doctor->image))
        <div class="mt-1 small text-muted">Current: {{ $doctor->image }}</div>
        @endif
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Linked Hospitals</label>
        <div class="row g-1">
            @foreach($hospitals as $hospital)
            <div class="col-md-4">
                <div class="form-check">
                    <input type="checkbox" name="hospitals[]" id="h_{{ $hospital->id }}" class="form-check-input"
                        value="{{ $hospital->id }}"
                        {{ in_array($hospital->id, old('hospitals', isset($doctor) ? $doctor->hospitals->pluck('id')->toArray() : [])) ? 'checked' : '' }}>
                    <label class="form-check-label small" for="h_{{ $hospital->id }}">{{ $hospital->name }}</label>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    <div class="col-md-6 d-flex align-items-end">
        <div class="form-check">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1"
                {{ old('is_active', $doctor->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label fw-semibold" for="is_active">Active</label>
        </div>
    </div>
</div>
