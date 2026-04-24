<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HospitalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $hospitals = [
            ['name' => 'City General Hospital', 'slug' => 'city-general-hospital', 'address' => '123 Main Street', 'city' => 'Yangon', 'state' => 'Yangon Region', 'phone' => '+95-1-234567', 'emergency_phone' => '+95-1-111', 'call_centre_phone' => '+95-1-200000', 'email' => 'info@citygeneralhospital.com', 'latitude' => 16.8661, 'longitude' => 96.1951, 'description' => 'A leading general hospital providing comprehensive medical care.', 'is_active' => true],
            ['name' => 'Mandalay Regional Hospital', 'slug' => 'mandalay-regional-hospital', 'address' => '456 Hospital Road', 'city' => 'Mandalay', 'state' => 'Mandalay Region', 'phone' => '+95-2-345678', 'emergency_phone' => '+95-2-112', 'call_centre_phone' => '+95-2-300000', 'email' => 'info@mandalayregional.com', 'latitude' => 21.9162, 'longitude' => 96.0840, 'description' => 'Regional hospital serving Mandalay and surrounding areas.', 'is_active' => true],
            ['name' => 'International Medical Centre', 'slug' => 'international-medical-centre', 'address' => '789 Park Avenue', 'city' => 'Yangon', 'state' => 'Yangon Region', 'phone' => '+95-1-456789', 'emergency_phone' => '+95-1-999', 'call_centre_phone' => '+95-1-400000', 'email' => 'info@imc-myanmar.com', 'latitude' => 16.8409, 'longitude' => 96.1735, 'description' => 'World-class international standard medical centre.', 'is_active' => true],
            ['name' => 'Grand Specialist Hospital', 'slug' => 'grand-specialist-hospital', 'address' => '321 Healthcare Blvd', 'city' => 'Naypyidaw', 'state' => 'Naypyidaw Union Territory', 'phone' => '+95-67-234567', 'emergency_phone' => '+95-67-119', 'call_centre_phone' => '+95-67-500000', 'email' => 'info@grandspecialist.com', 'latitude' => 19.7453, 'longitude' => 96.1289, 'description' => 'Specialist hospital with advanced diagnostic facilities.', 'is_active' => true],
            ['name' => 'Bago Teaching Hospital', 'slug' => 'bago-teaching-hospital', 'address' => '100 University Road', 'city' => 'Bago', 'state' => 'Bago Region', 'phone' => '+95-52-123456', 'emergency_phone' => '+95-52-911', 'call_centre_phone' => '+95-52-600000', 'email' => 'bago@teachinghospital.com', 'latitude' => 17.3348, 'longitude' => 96.4798, 'description' => 'Teaching hospital affiliated with medical university.', 'is_active' => true],
            ['name' => 'Pyin Oo Lwin District Hospital', 'slug' => 'pyin-oo-lwin-district-hospital', 'address' => '50 Highland Drive', 'city' => 'Pyin Oo Lwin', 'state' => 'Mandalay Region', 'phone' => '+95-85-12345', 'emergency_phone' => '+95-85-101', 'call_centre_phone' => '+95-85-700000', 'email' => 'pol@districthospital.com', 'latitude' => 22.0280, 'longitude' => 96.4694, 'description' => 'District hospital providing essential health services.', 'is_active' => true],
        ];

        foreach ($hospitals as $hospital) {
            \App\Models\Hospital::create($hospital);
        }
    }
}
