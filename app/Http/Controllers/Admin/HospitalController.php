<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hospital;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HospitalController extends Controller
{
    public function index()
    {
        $hospitals = Hospital::latest()->paginate(15);
        return view('admin.hospitals.index', compact('hospitals'));
    }

    public function create()
    {
        return view('admin.hospitals.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'                => 'required|string|max:255',
            'address'             => 'required|string|max:500',
            'city'                => 'required|string|max:100',
            'state'               => 'nullable|string|max:100',
            'phone'               => 'required|string|max:20',
            'emergency_phone'     => 'required|string|max:20',
            'call_centre_phone'   => 'required|string|max:20',
            'email'               => 'nullable|email|max:255',
            'website'             => 'nullable|url|max:255',
            'latitude'            => 'required|numeric',
            'longitude'           => 'required|numeric',
            'description'         => 'nullable|string',
            'image'               => 'nullable|image|max:2048',
            'is_active'           => 'boolean',
        ]);

        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('hospitals', 'public');
        }

        Hospital::create($data);

        return redirect()->route('admin.hospitals.index')->with('success', 'Hospital created successfully.');
    }

    public function edit(Hospital $hospital)
    {
        return view('admin.hospitals.edit', compact('hospital'));
    }

    public function update(Request $request, Hospital $hospital)
    {
        $data = $request->validate([
            'name'                => 'required|string|max:255',
            'address'             => 'required|string|max:500',
            'city'                => 'required|string|max:100',
            'state'               => 'nullable|string|max:100',
            'phone'               => 'required|string|max:20',
            'emergency_phone'     => 'required|string|max:20',
            'call_centre_phone'   => 'required|string|max:20',
            'email'               => 'nullable|email|max:255',
            'website'             => 'nullable|url|max:255',
            'latitude'            => 'required|numeric',
            'longitude'           => 'required|numeric',
            'description'         => 'nullable|string',
            'image'               => 'nullable|image|max:2048',
            'is_active'           => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('hospitals', 'public');
        } else {
            unset($data['image']);
        }

        $hospital->update($data);

        return redirect()->route('admin.hospitals.index')->with('success', 'Hospital updated successfully.');
    }

    public function destroy(Hospital $hospital)
    {
        $hospital->delete();
        return redirect()->route('admin.hospitals.index')->with('success', 'Hospital deleted successfully.');
    }
}
