<?php

namespace App\Http\Controllers;

use App\Models\Hospital;
use Illuminate\Http\Request;

class HospitalController extends Controller
{
    public function index(Request $request)
    {
        $query = Hospital::where('is_active', true)->with('doctors');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('city', 'like', '%' . $request->search . '%')
                  ->orWhere('address', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        $hospitals = $query->paginate(12);
        $cities = Hospital::where('is_active', true)->distinct()->pluck('city');

        return view('hospitals.index', compact('hospitals', 'cities'));
    }

    public function show(Hospital $hospital)
    {
        $hospital->load('doctors');
        return view('hospitals.show', compact('hospital'));
    }
}
