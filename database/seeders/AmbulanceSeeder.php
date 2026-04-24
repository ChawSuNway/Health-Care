<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AmbulanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ambulances = [
            ['service_name' => 'Yangon Emergency Ambulance', 'contact_number' => '+95-1-911', 'emergency_number' => '+95-1-999', 'coverage_area' => 'Yangon City and surrounding townships', 'city' => 'Yangon', 'availability_status' => 'available', 'vehicle_type' => 'advanced', 'description' => '24/7 emergency ambulance service covering all Yangon townships.', 'latitude' => 16.8661, 'longitude' => 96.1951, 'is_active' => true],
            ['service_name' => 'Mandalay Rescue Services', 'contact_number' => '+95-2-888', 'emergency_number' => '+95-2-999', 'coverage_area' => 'Mandalay City and suburbs', 'city' => 'Mandalay', 'availability_status' => 'available', 'vehicle_type' => 'basic', 'description' => 'Rapid response ambulance service for Mandalay region.', 'latitude' => 21.9162, 'longitude' => 96.0840, 'is_active' => true],
            ['service_name' => 'ICU Mobile Unit', 'contact_number' => '+95-1-7777', 'emergency_number' => '+95-1-8888', 'coverage_area' => 'Greater Yangon Area', 'city' => 'Yangon', 'availability_status' => 'busy', 'vehicle_type' => 'icu', 'description' => 'Fully equipped ICU ambulance for critical patients.', 'latitude' => 16.8500, 'longitude' => 96.1800, 'is_active' => true],
            ['service_name' => 'National Ambulance Service', 'contact_number' => '+95-67-555', 'emergency_number' => '+95-67-911', 'coverage_area' => 'Naypyidaw Union Territory', 'city' => 'Naypyidaw', 'availability_status' => 'available', 'vehicle_type' => 'advanced', 'description' => 'Government ambulance service for the capital city.', 'latitude' => 19.7453, 'longitude' => 96.1289, 'is_active' => true],
            ['service_name' => 'Neonatal Transport Unit', 'contact_number' => '+95-1-6666', 'emergency_number' => '+95-1-6777', 'coverage_area' => 'Yangon Specialty Transfer', 'city' => 'Yangon', 'availability_status' => 'available', 'vehicle_type' => 'neonatal', 'description' => 'Specialized neonatal intensive care transport for newborns.', 'latitude' => 16.8400, 'longitude' => 96.1600, 'is_active' => true],
        ];

        foreach ($ambulances as $ambulance) {
            \App\Models\Ambulance::create($ambulance);
        }
    }
}
