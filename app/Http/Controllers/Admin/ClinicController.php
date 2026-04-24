<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Clinic;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ClinicController extends Controller
{
    public function index()
    {
        $clinics = Clinic::latest()->paginate(15);
        return view('admin.clinics.index', compact('clinics'));
    }

    public function create()
    {
        return view('admin.clinics.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'             => 'required|string|max:255',
            'address'          => 'required|string|max:500',
            'city'             => 'required|string|max:100',
            'phone'            => 'required|string|max:20',
            'email'            => 'nullable|email|max:255',
            'services_offered' => 'required|string',
            'opening_hours'    => 'nullable|string|max:255',
            'latitude'         => 'required|numeric',
            'longitude'        => 'required|numeric',
            'image'            => 'nullable|image|max:2048',
            'is_active'        => 'boolean',
        ]);

        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('clinics', 'public');
        }

        Clinic::create($data);

        return redirect()->route('admin.clinics.index')->with('success', 'Clinic created successfully.');
    }

    public function edit(Clinic $clinic)
    {
        return view('admin.clinics.edit', compact('clinic'));
    }

    public function update(Request $request, Clinic $clinic)
    {
        $data = $request->validate([
            'name'             => 'required|string|max:255',
            'address'          => 'required|string|max:500',
            'city'             => 'required|string|max:100',
            'phone'            => 'required|string|max:20',
            'email'            => 'nullable|email|max:255',
            'services_offered' => 'required|string',
            'opening_hours'    => 'nullable|string|max:255',
            'latitude'         => 'required|numeric',
            'longitude'        => 'required|numeric',
            'image'            => 'nullable|image|max:2048',
            'is_active'        => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('clinics', 'public');
        } else {
            unset($data['image']);
        }

        $clinic->update($data);

        return redirect()->route('admin.clinics.index')->with('success', 'Clinic updated successfully.');
    }

    public function destroy(Clinic $clinic)
    {
        $clinic->delete();
        return redirect()->route('admin.clinics.index')->with('success', 'Clinic deleted successfully.');
    }
}
