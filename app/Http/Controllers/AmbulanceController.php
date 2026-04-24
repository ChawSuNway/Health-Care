<?php

namespace App\Http\Controllers;

use App\Models\Ambulance;
use Illuminate\Http\Request;

class AmbulanceController extends Controller
{
    public function index(Request $request)
    {
        $query = Ambulance::where('is_active', true);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('service_name', 'like', '%' . $request->search . '%')
                  ->orWhere('city', 'like', '%' . $request->search . '%')
                  ->orWhere('coverage_area', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('availability_status', $request->status);
        }

        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        if ($request->filled('type')) {
            $query->where('vehicle_type', $request->type);
        }

        $ambulances = $query->paginate(12);
        $cities = Ambulance::where('is_active', true)->distinct()->pluck('city');

        return view('ambulances.index', compact('ambulances', 'cities'));
    }

    public function show(Ambulance $ambulance)
    {
        return view('ambulances.show', compact('ambulance'));
    }
}
