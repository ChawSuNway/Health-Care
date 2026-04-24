<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $clinic->name ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">City <span class="text-danger">*</span></label>
        <input type="text" name="city" class="form-control" value="{{ old('city', $clinic->city ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Phone <span class="text-danger">*</span></label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $clinic->phone ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $clinic->email ?? '') }}">
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Address <span class="text-danger">*</span></label>
        <input type="text" name="address" class="form-control" value="{{ old('address', $clinic->address ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Opening Hours</label>
        <input type="text" name="opening_hours" class="form-control" value="{{ old('opening_hours', $clinic->opening_hours ?? '') }}" placeholder="e.g. Mon-Fri 8am-6pm">
    </div>
    <div class="col-md-3">
        <label class="form-label fw-semibold">Latitude <span class="text-danger">*</span></label>
        <input type="number" step="any" name="latitude" class="form-control" value="{{ old('latitude', $clinic->latitude ?? '') }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label fw-semibold">Longitude <span class="text-danger">*</span></label>
        <input type="number" step="any" name="longitude" class="form-control" value="{{ old('longitude', $clinic->longitude ?? '') }}" required>
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Services Offered <span class="text-danger">*</span></label>
        <textarea name="services_offered" class="form-control" rows="3" required>{{ old('services_offered', $clinic->services_offered ?? '') }}</textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Image</label>
        <input type="file" name="image" class="form-control" accept="image/*">
        @if(!empty($clinic->image))
        <div class="mt-1 small text-muted">Current: {{ $clinic->image }}</div>
        @endif
    </div>
    <div class="col-md-6 d-flex align-items-end">
        <div class="form-check">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1"
                {{ old('is_active', $clinic->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label fw-semibold" for="is_active">Active</label>
        </div>
    </div>
</div>
