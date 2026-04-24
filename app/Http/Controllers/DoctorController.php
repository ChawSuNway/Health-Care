<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Hospital;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $query = Doctor::where('is_active', true)->with('hospitals');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('specialization', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('specialization')) {
            $query->where('specialization', $request->specialization);
        }

        if ($request->filled('hospital')) {
            $query->whereHas('hospitals', fn($q) => $q->where('hospitals.id', $request->hospital));
        }

        if ($request->filled('availability')) {
            $query->where('availability_status', $request->availability);
        }

        $doctors = $query->paginate(12);
        $specializations = Doctor::where('is_active', true)->distinct()->pluck('specialization');
        $hospitals = Hospital::where('is_active', true)->pluck('name', 'id');

        return view('doctors.index', compact('doctors', 'specializations', 'hospitals'));
    }

    public function show(Doctor $doctor)
    {
        $doctor->load('hospitals');
        return view('doctors.show', compact('doctor'));
    }
}
