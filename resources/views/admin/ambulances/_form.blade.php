<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">Service Name <span class="text-danger">*</span></label>
        <input type="text" name="service_name" class="form-control" value="{{ old('service_name', $ambulance->service_name ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">City <span class="text-danger">*</span></label>
        <input type="text" name="city" class="form-control" value="{{ old('city', $ambulance->city ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Contact Number <span class="text-danger">*</span></label>
        <input type="text" name="contact_number" class="form-control" value="{{ old('contact_number', $ambulance->contact_number ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Emergency Number</label>
        <input type="text" name="emergency_number" class="form-control" value="{{ old('emergency_number', $ambulance->emergency_number ?? '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Coverage Area <span class="text-danger">*</span></label>
        <input type="text" name="coverage_area" class="form-control" value="{{ old('coverage_area', $ambulance->coverage_area ?? '') }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label fw-semibold">Vehicle Type <span class="text-danger">*</span></label>
        <select name="vehicle_type" class="form-select" required>
            @foreach(['basic','advanced','icu','neonatal'] as $t)
            <option value="{{ $t }}" {{ old('vehicle_type', $ambulance->vehicle_type ?? '') === $t ? 'selected' : '' }}>
                {{ ucfirst($t) }}
            </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label fw-semibold">Availability <span class="text-danger">*</span></label>
        <select name="availability_status" class="form-select" required>
            @foreach(['available','busy','offline'] as $s)
            <option value="{{ $s }}" {{ old('availability_status', $ambulance->availability_status ?? '') === $s ? 'selected' : '' }}>
                {{ ucfirst($s) }}
            </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Latitude <span class="text-danger">*</span></label>
        <input type="number" step="any" name="latitude" class="form-control" value="{{ old('latitude', $ambulance->latitude ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Longitude <span class="text-danger">*</span></label>
        <input type="number" step="any" name="longitude" class="form-control" value="{{ old('longitude', $ambulance->longitude ?? '') }}" required>
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Description</label>
        <textarea name="description" class="form-control" rows="3">{{ old('description', $ambulance->description ?? '') }}</textarea>
    </div>
    <div class="col-md-6 d-flex align-items-end">
        <div class="form-check">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1"
                {{ old('is_active', $ambulance->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label fw-semibold" for="is_active">Active</label>
        </div>
    </div>
</div>
