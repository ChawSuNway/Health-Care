<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $doctors = [
            ['name' => 'Dr. Aung Kyaw Zin', 'slug' => 'dr-aung-kyaw-zin', 'specialization' => 'Cardiology', 'qualification' => 'MD, MRCP (UK)', 'phone' => '+95-9-111222333', 'email' => 'akz@hospital.com', 'experience_years' => 15, 'available_days' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'], 'available_from' => '09:00', 'available_to' => '17:00', 'availability_status' => 'available', 'consultation_fee' => 30000.00, 'is_active' => true],
            ['name' => 'Dr. Thida Myint', 'slug' => 'dr-thida-myint', 'specialization' => 'Pediatrics', 'qualification' => 'MD, MRCPCH', 'phone' => '+95-9-444555666', 'email' => 'tm@hospital.com', 'experience_years' => 10, 'available_days' => ['Mon', 'Wed', 'Fri', 'Sat'], 'available_from' => '10:00', 'available_to' => '18:00', 'availability_status' => 'available', 'consultation_fee' => 25000.00, 'is_active' => true],
            ['name' => 'Dr. Kyaw Soe Hlaing', 'slug' => 'dr-kyaw-soe-hlaing', 'specialization' => 'Neurology', 'qualification' => 'MD, DM Neurology', 'phone' => '+95-9-777888999', 'email' => 'ksh@hospital.com', 'experience_years' => 20, 'available_days' => ['Tue', 'Thu', 'Sat'], 'available_from' => '08:00', 'available_to' => '16:00', 'availability_status' => 'busy', 'consultation_fee' => 50000.00, 'is_active' => true],
            ['name' => 'Dr. Su Su Win', 'slug' => 'dr-su-su-win', 'specialization' => 'Obstetrics & Gynecology', 'qualification' => 'MBBS, MRCOG', 'phone' => '+95-9-123456789', 'email' => 'ssw@hospital.com', 'experience_years' => 12, 'available_days' => ['Mon', 'Tue', 'Wed', 'Thu'], 'available_from' => '09:00', 'available_to' => '15:00', 'availability_status' => 'available', 'consultation_fee' => 35000.00, 'is_active' => true],
            ['name' => 'Dr. Zaw Lin Tun', 'slug' => 'dr-zaw-lin-tun', 'specialization' => 'Orthopedics', 'qualification' => 'MBBS, MS Orthopedics', 'phone' => '+95-9-987654321', 'email' => 'zlt@hospital.com', 'experience_years' => 8, 'available_days' => ['Mon', 'Wed', 'Fri'], 'available_from' => '11:00', 'available_to' => '19:00', 'availability_status' => 'available', 'consultation_fee' => 40000.00, 'is_active' => true],
            ['name' => 'Dr. Myat Noe', 'slug' => 'dr-myat-noe', 'specialization' => 'Dermatology', 'qualification' => 'MBBS, MRCP (Dermatology)', 'phone' => '+95-9-246813579', 'email' => 'mn@hospital.com', 'experience_years' => 6, 'available_days' => ['Tue', 'Thu', 'Sat', 'Sun'], 'available_from' => '10:00', 'available_to' => '18:00', 'availability_status' => 'available', 'consultation_fee' => 20000.00, 'is_active' => true],
        ];

        foreach ($doctors as $doctor) {
            \App\Models\Doctor::create($doctor);
        }

        // Attach doctors to hospitals (many-to-many)
        $hospital1 = \App\Models\Hospital::find(1);
        $hospital2 = \App\Models\Hospital::find(2);
        $hospital3 = \App\Models\Hospital::find(3);

        if ($hospital1) {
            $hospital1->doctors()->sync([1, 2, 5]);
        }
        if ($hospital2) {
            $hospital2->doctors()->sync([3, 4]);
        }
        if ($hospital3) {
            $hospital3->doctors()->sync([1, 3, 6]);
        }
    }
}
