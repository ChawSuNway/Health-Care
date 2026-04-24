<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $hospital->name ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">City <span class="text-danger">*</span></label>
        <input type="text" name="city" class="form-control" value="{{ old('city', $hospital->city ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">State</label>
        <input type="text" name="state" class="form-control" value="{{ old('state', $hospital->state ?? '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Phone <span class="text-danger">*</span></label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $hospital->phone ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Emergency Phone <span class="text-danger">*</span></label>
        <input type="text" name="emergency_phone" class="form-control" value="{{ old('emergency_phone', $hospital->emergency_phone ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Call Centre Phone <span class="text-danger">*</span></label>
        <input type="text" name="call_centre_phone" class="form-control" value="{{ old('call_centre_phone', $hospital->call_centre_phone ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $hospital->email ?? '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Website</label>
        <input type="url" name="website" class="form-control" value="{{ old('website', $hospital->website ?? '') }}" placeholder="https://...">
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Address <span class="text-danger">*</span></label>
        <input type="text" name="address" class="form-control" value="{{ old('address', $hospital->address ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Latitude <span class="text-danger">*</span></label>
        <input type="number" step="any" name="latitude" class="form-control" value="{{ old('latitude', $hospital->latitude ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Longitude <span class="text-danger">*</span></label>
        <input type="number" step="any" name="longitude" class="form-control" value="{{ old('longitude', $hospital->longitude ?? '') }}" required>
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Description</label>
        <textarea name="description" class="form-control" rows="3">{{ old('description', $hospital->description ?? '') }}</textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Image</label>
        <input type="file" name="image" class="form-control" accept="image/*">
        @if(!empty($hospital->image))
        <div class="mt-1 small text-muted">Current: {{ $hospital->image }}</div>
        @endif
    </div>
    <div class="col-md-6 d-flex align-items-end">
        <div class="form-check">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1"
                {{ old('is_active', $hospital->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label fw-semibold" for="is_active">Active</label>
        </div>
    </div>
</div>
