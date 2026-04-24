<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClinicSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clinics = [
            ['name' => 'North Star Clinic', 'slug' => 'north-star-clinic', 'address' => '12 North Road', 'city' => 'Yangon', 'phone' => '+95-1-111000', 'email' => 'info@northstarclinic.com', 'services_offered' => 'General Medicine, Minor Surgery, Vaccinations, Health Check-up', 'opening_hours' => 'Mon-Sat: 8:00 AM - 8:00 PM', 'latitude' => 16.8600, 'longitude' => 96.1500, 'is_active' => true],
            ['name' => 'Green Life Medical Clinic', 'slug' => 'green-life-medical-clinic', 'address' => '45 Garden Boulevard', 'city' => 'Yangon', 'phone' => '+95-1-222000', 'email' => 'info@greenlifeclinic.com', 'services_offered' => 'Family Medicine, Pediatrics, Women Health, Dental Care', 'opening_hours' => 'Daily: 9:00 AM - 9:00 PM', 'latitude' => 16.8450, 'longitude' => 96.1650, 'is_active' => true],
            ['name' => 'Royal Medical Centre', 'slug' => 'royal-medical-centre-clinic', 'address' => '88 Royal Lane', 'city' => 'Mandalay', 'phone' => '+95-2-333000', 'email' => 'info@royalmedical.com', 'services_offered' => 'General Consultation, Lab Tests, X-Ray, Pharmacy', 'opening_hours' => 'Mon-Fri: 8:00 AM - 6:00 PM, Sat: 8:00 AM - 2:00 PM', 'latitude' => 21.9100, 'longitude' => 96.0900, 'is_active' => true],
            ['name' => 'Sunrise Health Clinic', 'slug' => 'sunrise-health-clinic', 'address' => '200 Sunrise Road', 'city' => 'Bago', 'phone' => '+95-52-444000', 'email' => 'info@sunriseclinic.com', 'services_offered' => 'General Medicine, Physiotherapy, Nutrition Counseling', 'opening_hours' => 'Mon-Sat: 7:30 AM - 7:30 PM', 'latitude' => 17.3400, 'longitude' => 96.4800, 'is_active' => true],
            ['name' => 'City Care Clinic', 'slug' => 'city-care-clinic', 'address' => '500 Central Avenue', 'city' => 'Naypyidaw', 'phone' => '+95-67-555000', 'email' => 'info@citycareclinic.com', 'services_offered' => 'Emergency First Aid, General Medicine, Specialist Referrals, Pharmacy', 'opening_hours' => '24 Hours', 'latitude' => 19.7400, 'longitude' => 96.1200, 'is_active' => true],
            ['name' => 'Family First Clinic', 'slug' => 'family-first-clinic', 'address' => '77 Family Street', 'city' => 'Yangon', 'phone' => '+95-1-666000', 'email' => 'info@familyfirstclinic.com', 'services_offered' => 'Family Medicine, Prenatal Care, Child Health, Immunizations, Chronic Disease Management', 'opening_hours' => 'Mon-Sat: 8:00 AM - 8:00 PM', 'latitude' => 16.8750, 'longitude' => 96.1400, 'is_active' => true],
        ];

        foreach ($clinics as $clinic) {
            \App\Models\Clinic::create($clinic);
        }
    }
}
