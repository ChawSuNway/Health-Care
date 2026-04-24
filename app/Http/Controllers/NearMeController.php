<?php

namespace App\Http\Controllers;

use App\Models\Ambulance;
use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\Hospital;
use Illuminate\Http\Request;

class NearMeController extends Controller
{
    public function index()
    {
        return view('near-me');
    }

    public function search(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius' => 'nullable|numeric|min:1|max:100',
        ]);

        $lat = $request->latitude;
        $lng = $request->longitude;
        $radius = $request->radius ?? 10; // km

        $haversine = "(6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude))))";

        $hospitals = Hospital::where('is_active', true)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->selectRaw("*, {$haversine} AS distance", [$lat, $lng, $lat])
            ->having('distance', '<=', $radius)
            ->orderBy('distance')
            ->take(10)
            ->get();

        $clinics = Clinic::where('is_active', true)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->selectRaw("*, {$haversine} AS distance", [$lat, $lng, $lat])
            ->having('distance', '<=', $radius)
            ->orderBy('distance')
            ->take(10)
            ->get();

        $doctors = Doctor::where('is_active', true)
            ->whereHas('hospitals', function ($q) use ($lat, $lng, $radius, $haversine) {
                $q->whereNotNull('latitude')
                  ->whereNotNull('longitude')
                  ->selectRaw("*, {$haversine} AS distance", [$lat, $lng, $lat])
                  ->having('distance', '<=', $radius);
            })
            ->with('hospitals')
            ->take(10)
            ->get();

        $ambulances = Ambulance::where('is_active', true)
            ->where('availability_status', 'available')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->selectRaw("*, {$haversine} AS distance", [$lat, $lng, $lat])
            ->having('distance', '<=', $radius)
            ->orderBy('distance')
            ->take(5)
            ->get();

        return response()->json([
            'hospitals' => $hospitals,
            'clinics' => $clinics,
            'doctors' => $doctors,
            'ambulances' => $ambulances,
        ]);
    }
}
