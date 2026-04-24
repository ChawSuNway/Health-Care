<?php

namespace App\Http\Controllers;

use App\Models\Clinic;
use Illuminate\Http\Request;

class ClinicController extends Controller
{
    public function index(Request $request)
    {
        $query = Clinic::where('is_active', true);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('city', 'like', '%' . $request->search . '%')
                  ->orWhere('services_offered', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        $clinics = $query->paginate(12);
        $cities = Clinic::where('is_active', true)->distinct()->pluck('city');

        return view('clinics.index', compact('clinics', 'cities'));
    }

    public function show(Clinic $clinic)
    {
        return view('clinics.show', compact('clinic'));
    }
}
