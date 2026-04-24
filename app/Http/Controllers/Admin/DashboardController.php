<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ambulance;
use App\Models\Centre;
use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\Hospital;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'hospitalCount'  => Hospital::count(),
            'doctorCount'    => Doctor::count(),
            'clinicCount'    => Clinic::count(),
            'centreCount'    => Centre::count(),
            'ambulanceCount' => Ambulance::count(),
        ]);
    }
}
