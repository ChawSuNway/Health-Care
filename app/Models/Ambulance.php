<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ambulance extends Model
{
    protected $fillable = [
        'service_name', 'contact_number', 'emergency_number', 'coverage_area',
        'city', 'availability_status', 'vehicle_type', 'description',
        'latitude', 'longitude', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function getStatusBadgeClass(): string
    {
        return match ($this->availability_status) {
            'available' => 'bg-success',
            'busy' => 'bg-warning',
            default => 'bg-danger',
        };
    }

    public function getDirectionsUrl(): string
    {
        if ($this->latitude && $this->longitude) {
            return "https://www.google.com/maps/dir/?api=1&destination={$this->latitude},{$this->longitude}";
        }
        return "https://www.google.com/maps/search/" . urlencode($this->city);
    }
}
