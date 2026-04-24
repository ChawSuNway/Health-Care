<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ambulance;
use Illuminate\Http\Request;

class AmbulanceController extends Controller
{
    public function index()
    {
        $ambulances = Ambulance::latest()->paginate(15);
        return view('admin.ambulances.index', compact('ambulances'));
    }

    public function create()
    {
        return view('admin.ambulances.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'service_name'        => 'required|string|max:255',
            'contact_number'      => 'required|string|max:20',
            'emergency_number'    => 'nullable|string|max:20',
            'coverage_area'       => 'required|string|max:255',
            'city'                => 'required|string|max:100',
            'availability_status' => 'required|in:available,busy,offline',
            'vehicle_type'        => 'required|in:basic,advanced,icu,neonatal',
            'description'         => 'nullable|string',
            'latitude'            => 'required|numeric',
            'longitude'           => 'required|numeric',
            'is_active'           => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        Ambulance::create($data);

        return redirect()->route('admin.ambulances.index')->with('success', 'Ambulance created successfully.');
    }

    public function edit(Ambulance $ambulance)
    {
        return view('admin.ambulances.edit', compact('ambulance'));
    }

    public function update(Request $request, Ambulance $ambulance)
    {
        $data = $request->validate([
            'service_name'        => 'required|string|max:255',
            'contact_number'      => 'required|string|max:20',
            'emergency_number'    => 'nullable|string|max:20',
            'coverage_area'       => 'required|string|max:255',
            'city'                => 'required|string|max:100',
            'availability_status' => 'required|in:available,busy,offline',
            'vehicle_type'        => 'required|in:basic,advanced,icu,neonatal',
            'description'         => 'nullable|string',
            'latitude'            => 'required|numeric',
            'longitude'           => 'required|numeric',
            'is_active'           => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        $ambulance->update($data);

        return redirect()->route('admin.ambulances.index')->with('success', 'Ambulance updated successfully.');
    }

    public function destroy(Ambulance $ambulance)
    {
        $ambulance->delete();
        return redirect()->route('admin.ambulances.index')->with('success', 'Ambulance deleted successfully.');
    }
}
