<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Hospital;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::latest()->paginate(15);
        return view('admin.doctors.index', compact('doctors'));
    }

    public function create()
    {
        $hospitals = Hospital::orderBy('name')->get();
        return view('admin.doctors.create', compact('hospitals'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'                => 'required|string|max:255',
            'specialization'      => 'required|string|max:255',
            'qualification'       => 'required|string|max:255',
            'phone'               => 'nullable|string|max:20',
            'email'               => 'nullable|email|max:255',
            'image'               => 'nullable|image|max:2048',
            'bio'                 => 'nullable|string',
            'experience_years'    => 'required|integer|min:0',
            'available_days'      => 'nullable|array',
            'available_from'      => 'nullable|date_format:H:i',
            'available_to'        => 'nullable|date_format:H:i',
            'availability_status' => 'required|in:available,busy,unavailable',
            'consultation_fee'    => 'required|numeric|min:0',
            'is_active'           => 'boolean',
            'hospitals'           => 'nullable|array',
            'hospitals.*'         => 'exists:hospitals,id',
        ]);

        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active');
        $data['available_days'] = $request->input('available_days', []);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('doctors', 'public');
        }

        $doctor = Doctor::create($data);

        if ($request->filled('hospitals')) {
            $doctor->hospitals()->sync($request->input('hospitals'));
        }

        return redirect()->route('admin.doctors.index')->with('success', 'Doctor created successfully.');
    }

    public function edit(Doctor $doctor)
    {
        $hospitals = Hospital::orderBy('name')->get();
        $doctor->load('hospitals');
        return view('admin.doctors.edit', compact('doctor', 'hospitals'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $data = $request->validate([
            'name'                => 'required|string|max:255',
            'specialization'      => 'required|string|max:255',
            'qualification'       => 'required|string|max:255',
            'phone'               => 'nullable|string|max:20',
            'email'               => 'nullable|email|max:255',
            'image'               => 'nullable|image|max:2048',
            'bio'                 => 'nullable|string',
            'experience_years'    => 'required|integer|min:0',
            'available_days'      => 'nullable|array',
            'available_from'      => 'nullable|date_format:H:i',
            'available_to'        => 'nullable|date_format:H:i',
            'availability_status' => 'required|in:available,busy,unavailable',
            'consultation_fee'    => 'required|numeric|min:0',
            'is_active'           => 'boolean',
            'hospitals'           => 'nullable|array',
            'hospitals.*'         => 'exists:hospitals,id',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['available_days'] = $request->input('available_days', []);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('doctors', 'public');
        } else {
            unset($data['image']);
        }

        $doctor->update($data);
        $doctor->hospitals()->sync($request->input('hospitals', []));

        return redirect()->route('admin.doctors.index')->with('success', 'Doctor updated successfully.');
    }

    public function destroy(Doctor $doctor)
    {
        $doctor->delete();
        return redirect()->route('admin.doctors.index')->with('success', 'Doctor deleted successfully.');
    }
}
