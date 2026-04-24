<?php

namespace App\Http\Controllers;

use App\Models\Centre;
use Illuminate\Http\Request;

class CentreController extends Controller
{
    public function index(Request $request)
    {
        $query = Centre::where('is_active', true);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('city', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        $centres = $query->paginate(12);
        $types = ['diagnostic', 'treatment', 'rehabilitation', 'specialist', 'imaging', 'laboratory', 'other'];
        $cities = Centre::where('is_active', true)->distinct()->pluck('city');

        return view('centres.index', compact('centres', 'types', 'cities'));
    }

    public function show(Centre $centre)
    {
        return view('centres.show', compact('centre'));
    }
}
