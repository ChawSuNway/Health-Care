<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CentreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $centres = [
            ['name' => 'Yangon Diagnostic Centre', 'slug' => 'yangon-diagnostic-centre', 'type' => 'diagnostic', 'address' => '55 Pyay Road', 'city' => 'Yangon', 'phone' => '+95-1-500100', 'email' => 'info@yangondiag.com', 'services' => 'X-Ray, MRI, CT Scan, Ultrasound, Blood Tests, Urine Analysis', 'latitude' => 16.8700, 'longitude' => 96.1600, 'is_active' => true],
            ['name' => 'Mandalay Imaging Centre', 'slug' => 'mandalay-imaging-centre', 'type' => 'imaging', 'address' => '22 University Avenue', 'city' => 'Mandalay', 'phone' => '+95-2-600200', 'email' => 'info@mandalayimaging.com', 'services' => 'MRI, CT Scan, PET Scan, Mammography, Fluoroscopy', 'latitude' => 21.9200, 'longitude' => 96.0800, 'is_active' => true],
            ['name' => 'Central Rehabilitation Centre', 'slug' => 'central-rehabilitation-centre', 'type' => 'rehabilitation', 'address' => '10 Garden Road', 'city' => 'Yangon', 'phone' => '+95-1-700300', 'email' => 'info@centralrehab.com', 'services' => 'Physiotherapy, Occupational Therapy, Speech Therapy, Hydrotherapy', 'latitude' => 16.8500, 'longitude' => 96.1800, 'is_active' => true],
            ['name' => 'Delta Laboratory Services', 'slug' => 'delta-laboratory-services', 'type' => 'laboratory', 'address' => '78 Strand Road', 'city' => 'Yangon', 'phone' => '+95-1-800400', 'email' => 'lab@deltaservices.com', 'services' => 'Blood Tests, Histopathology, Microbiology, Virology, Genetic Testing', 'latitude' => 16.7800, 'longitude' => 96.1600, 'is_active' => true],
            ['name' => 'Heart Specialist Centre', 'slug' => 'heart-specialist-centre', 'type' => 'specialist', 'address' => '200 Insein Road', 'city' => 'Yangon', 'phone' => '+95-1-900500', 'email' => 'info@heartspecialist.com', 'services' => 'Cardiac Catheterization, Echocardiography, Holter Monitoring, ECG', 'latitude' => 16.9000, 'longitude' => 96.1400, 'is_active' => true],
        ];

        foreach ($centres as $centre) {
            \App\Models\Centre::create($centre);
        }
    }
}
