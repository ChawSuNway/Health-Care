@extends('layouts.app')

@section('title', 'Near Me - Find Nearby Healthcare')

@push('styles')
<style>
    #map { height: 420px; width: 100%; border-radius: 12px; }
    .result-card { cursor: pointer; transition: border-color .2s; }
    .result-card:hover { border-color: #0d6efd !important; }
    .distance-badge { font-size: 0.75rem; }
    #loading { display: none; }
</style>
@endpush

@section('content')
<div class="container py-5">
    <h2 class="section-title mb-2">Near Me</h2>
    <p class="text-muted mb-4">Find hospitals, clinics, doctors and ambulances closest to your location.</p>

    {{-- Location & Radius Controls --}}
    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Search Radius</label>
                    <select id="radius" class="form-select">
                        <option value="5">Within 5 km</option>
                        <option value="10" selected>Within 10 km</option>
                        <option value="20">Within 20 km</option>
                        <option value="50">Within 50 km</option>
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-semibold">Your Location</label>
                    <input type="text" id="location-display" class="form-control" placeholder="Click 'Detect Location' to get your position" readonly>
                </div>
                <div class="col-md-3">
                    <button id="detect-btn" class="btn btn-primary w-100" onclick="detectLocation()">
                        <i class="bi bi-geo-alt-fill me-2"></i>Detect Location
                    </button>
                </div>
            </div>
            <div id="loading" class="text-center mt-3">
                <div class="spinner-border text-primary" role="status"></div>
                <span class="ms-2 text-muted">Searching nearby...</span>
            </div>
        </div>
    </div>

    {{-- Map --}}
    <div class="card mb-4">
        <div class="card-body p-2">
            <div id="map">
                <div class="d-flex align-items-center justify-content-center h-100 text-muted">
                    <div class="text-center">
                        <i class="bi bi-geo-alt fs-1 d-block mb-2"></i>
                        <p>Click "Detect Location" to load the map</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Results --}}
    <div id="results" class="d-none">
        {{-- Hospitals --}}
        <div id="hospitals-section" class="mb-5">
            <h4 class="section-title mb-3">
                <i class="bi bi-hospital text-primary me-2"></i>Nearby Hospitals
            </h4>
            <div id="hospitals-list" class="row g-3"></div>
        </div>

        {{-- Doctors --}}
        <div id="doctors-section" class="mb-5">
            <h4 class="section-title mb-3">
                <i class="bi bi-person-badge text-success me-2"></i>Nearby Doctors
            </h4>
            <div id="doctors-list" class="row g-3"></div>
        </div>

        {{-- Clinics --}}
        <div id="clinics-section" class="mb-5">
            <h4 class="section-title mb-3">
                <i class="bi bi-shop text-warning me-2"></i>Nearby Clinics
            </h4>
            <div id="clinics-list" class="row g-3"></div>
        </div>

        {{-- Ambulances --}}
        <div id="ambulances-section" class="mb-5">
            <h4 class="section-title mb-3">
                <i class="bi bi-truck text-danger me-2"></i>Available Ambulances
            </h4>
            <div id="ambulances-list" class="row g-3"></div>
        </div>
    </div>

    <div id="no-results" class="d-none text-center py-5 text-muted">
        <i class="bi bi-geo-alt fs-1 d-block mb-3"></i>
        <h5>No healthcare services found within the selected radius.</h5>
        <p>Try increasing the search radius.</p>
    </div>
</div>
@endsection

@push('scripts')
<script>
let userLat = null, userLng = null;
let mapInstance = null;

function detectLocation() {
    if (!navigator.geolocation) {
        alert('Geolocation is not supported by your browser.');
        return;
    }

    document.getElementById('detect-btn').disabled = true;
    document.getElementById('detect-btn').innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Detecting...';

    navigator.geolocation.getCurrentPosition(
        function(pos) {
            userLat = pos.coords.latitude;
            userLng = pos.coords.longitude;
            document.getElementById('location-display').value = `${userLat.toFixed(5)}, ${userLng.toFixed(5)}`;
            document.getElementById('detect-btn').disabled = false;
            document.getElementById('detect-btn').innerHTML = '<i class="bi bi-arrow-clockwise me-2"></i>Search Again';
            loadMap(userLat, userLng);
            searchNearby(userLat, userLng);
        },
        function(err) {
            alert('Unable to get location: ' + err.message);
            document.getElementById('detect-btn').disabled = false;
            document.getElementById('detect-btn').innerHTML = '<i class="bi bi-geo-alt-fill me-2"></i>Detect Location';
        },
        { timeout: 10000 }
    );
}

function loadMap(lat, lng) {
    const mapEl = document.getElementById('map');
    mapEl.innerHTML = `<iframe
        src="https://maps.google.com/maps?q=${lat},${lng}&z=13&output=embed"
        width="100%" height="420" style="border:0;border-radius:12px;"
        allowfullscreen loading="lazy"></iframe>`;
}

function searchNearby(lat, lng) {
    const radius = document.getElementById('radius').value;
    document.getElementById('loading').style.display = 'block';
    document.getElementById('results').classList.add('d-none');
    document.getElementById('no-results').classList.add('d-none');

    fetch('{{ route("near-me.search") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ latitude: lat, longitude: lng, radius: radius })
    })
    .then(r => r.json())
    .then(data => {
        document.getElementById('loading').style.display = 'none';
        renderResults(data);
    })
    .catch(err => {
        document.getElementById('loading').style.display = 'none';
        console.error('Search error:', err);
        alert('Error searching nearby. Please try again.');
    });
}

function renderResults(data) {
    const hasAny = data.hospitals.length || data.doctors.length || data.clinics.length || data.ambulances.length;

    if (!hasAny) {
        document.getElementById('no-results').classList.remove('d-none');
        return;
    }

    document.getElementById('results').classList.remove('d-none');

    // Hospitals
    renderList('hospitals-list', data.hospitals, item => `
        <div class="col-md-6 col-lg-4">
            <div class="card result-card border h-100">
                <div class="card-body">
                    <h6 class="fw-bold"><i class="bi bi-hospital text-primary me-1"></i>${item.name}</h6>
                    <p class="text-muted small mb-1"><i class="bi bi-geo-alt me-1"></i>${item.city}</p>
                    <p class="text-muted small mb-2"><i class="bi bi-telephone me-1"></i>${item.phone}</p>
                    ${item.distance ? `<span class="badge bg-primary distance-badge">${parseFloat(item.distance).toFixed(1)} km away</span>` : ''}
                </div>
                <div class="card-footer bg-transparent d-flex gap-1">
                    <a href="tel:${item.emergency_phone}" class="btn btn-emergency btn-sm flex-fill">Emergency</a>
                    <a href="https://www.google.com/maps/dir/?api=1&destination=${item.latitude},${item.longitude}" target="_blank" class="btn map-btn btn-sm flex-fill">Directions</a>
                </div>
            </div>
        </div>`);

    // Doctors
    renderList('doctors-list', data.doctors, item => `
        <div class="col-md-6 col-lg-4">
            <div class="card result-card border h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="rounded-circle bg-success bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0" style="width:48px;height:48px">
                            <i class="bi bi-person-badge text-success fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0">${item.name}</h6>
                            <p class="text-primary small mb-0">${item.specialization}</p>
                        </div>
                    </div>
                    <p class="text-muted small mb-1"><i class="bi bi-award me-1"></i>${item.qualification}</p>
                    ${item.consultation_fee ? `<p class="text-success small mb-1"><i class="bi bi-currency-dollar me-1"></i>${parseInt(item.consultation_fee).toLocaleString()} Ks</p>` : ''}
                </div>
                <div class="card-footer bg-transparent">
                    ${item.phone ? `<a href="tel:${item.phone}" class="btn btn-outline-success btn-sm w-100"><i class="bi bi-telephone me-1"></i>Call Doctor</a>` : '<span class="text-muted small">No phone listed</span>'}
                </div>
            </div>
        </div>`);

    // Clinics
    renderList('clinics-list', data.clinics, item => `
        <div class="col-md-6 col-lg-4">
            <div class="card result-card border h-100">
                <div class="card-body">
                    <h6 class="fw-bold"><i class="bi bi-shop text-warning me-1"></i>${item.name}</h6>
                    <p class="text-muted small mb-1"><i class="bi bi-geo-alt me-1"></i>${item.city}</p>
                    <p class="text-muted small mb-2"><i class="bi bi-telephone me-1"></i>${item.phone}</p>
                    ${item.distance ? `<span class="badge bg-warning text-dark distance-badge">${parseFloat(item.distance).toFixed(1)} km away</span>` : ''}
                </div>
                <div class="card-footer bg-transparent">
                    <a href="tel:${item.phone}" class="btn btn-outline-success btn-sm w-100">
                        <i class="bi bi-telephone me-1"></i>Call Clinic
                    </a>
                </div>
            </div>
        </div>`);

    // Ambulances
    renderList('ambulances-list', data.ambulances, item => `
        <div class="col-md-6 col-lg-3">
            <div class="card result-card border h-100 ambulance-card ${item.availability_status}">
                <div class="card-body text-center">
                    <i class="bi bi-truck fs-2 text-danger d-block mb-2"></i>
                    <h6 class="fw-bold">${item.service_name}</h6>
                    <p class="text-muted small mb-2">${item.city}</p>
                    ${item.distance ? `<span class="badge bg-danger distance-badge mb-2">${parseFloat(item.distance).toFixed(1)} km away</span>` : ''}
                    <a href="tel:${item.contact_number}" class="btn btn-emergency btn-sm w-100 mt-1">
                        <i class="bi bi-telephone-fill me-1"></i>${item.contact_number}
                    </a>
                </div>
            </div>
        </div>`);
}

function renderList(containerId, items, template) {
    const container = document.getElementById(containerId);
    container.innerHTML = items.length
        ? items.map(template).join('')
        : '<div class="col-12 text-muted text-center py-3">None found nearby.</div>';
}

document.getElementById('radius').addEventListener('change', function() {
    if (userLat && userLng) searchNearby(userLat, userLng);
});
</script>
@endpush
