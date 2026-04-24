<?php

namespace App\Http\Controllers;

use App\Models\Hospital;
use App\Models\Doctor;
use App\Models\Clinic;
use App\Models\Ambulance;
use App\Models\Centre;

class HomeController extends Controller
{
    public function index()
    {
        $hospitals = Hospital::where('is_active', true)->take(6)->get();
        $doctors = Doctor::where('is_active', true)->take(6)->get();
        $ambulances = Ambulance::where('availability_status', 'available')->take(4)->get();
        $clinics = Clinic::where('is_active', true)->take(4)->get();
        $centres = Centre::where('is_active', true)->take(4)->get();

        $stats = [
            'hospitals'  => Hospital::where('is_active', true)->count(),
            'doctors'    => Doctor::where('is_active', true)->count(),
            'clinics'    => Clinic::where('is_active', true)->count(),
            'ambulances' => Ambulance::where('is_active', true)->count(),
        ];

        return view('home', compact('hospitals', 'doctors', 'ambulances', 'clinics', 'centres', 'stats'));
    }
}
