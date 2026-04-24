<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $centre->name ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Type <span class="text-danger">*</span></label>
        <select name="type" class="form-select" required>
            @foreach(['diagnostic','treatment','rehabilitation','specialist','imaging','laboratory','other'] as $t)
            <option value="{{ $t }}" {{ old('type', $centre->type ?? '') === $t ? 'selected' : '' }}>
                {{ ucfirst($t) }}
            </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">City <span class="text-danger">*</span></label>
        <input type="text" name="city" class="form-control" value="{{ old('city', $centre->city ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Phone <span class="text-danger">*</span></label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $centre->phone ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $centre->email ?? '') }}">
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Address <span class="text-danger">*</span></label>
        <input type="text" name="address" class="form-control" value="{{ old('address', $centre->address ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Latitude <span class="text-danger">*</span></label>
        <input type="number" step="any" name="latitude" class="form-control" value="{{ old('latitude', $centre->latitude ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Longitude <span class="text-danger">*</span></label>
        <input type="number" step="any" name="longitude" class="form-control" value="{{ old('longitude', $centre->longitude ?? '') }}" required>
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Services</label>
        <textarea name="services" class="form-control" rows="3">{{ old('services', $centre->services ?? '') }}</textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Image</label>
        <input type="file" name="image" class="form-control" accept="image/*">
        @if(!empty($centre->image))
        <div class="mt-1 small text-muted">Current: {{ $centre->image }}</div>
        @endif
    </div>
    <div class="col-md-6 d-flex align-items-end">
        <div class="form-check">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1"
                {{ old('is_active', $centre->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label fw-semibold" for="is_active">Active</label>
        </div>
    </div>
</div>
