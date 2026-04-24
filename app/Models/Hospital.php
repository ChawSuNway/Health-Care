<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Hospital extends Model
{
    protected $fillable = [
        'name', 'slug', 'address', 'city', 'state', 'phone',
        'emergency_phone', 'call_centre_phone', 'email', 'website',
        'latitude', 'longitude', 'description', 'image', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->name);
            }
        });
    }

    public function doctors()
    {
        return $this->belongsToMany(Doctor::class, 'hospital_doctor')
            ->withPivot('department', 'schedule_days')
            ->withTimestamps();
    }

    public function getDirectionsUrl(): string
    {
        if ($this->latitude && $this->longitude) {
            return "https://www.google.com/maps/dir/?api=1&destination={$this->latitude},{$this->longitude}";
        }
        return "https://www.google.com/maps/search/" . urlencode($this->address . ' ' . $this->city);
    }
}
