<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Doctor extends Model
{
    protected $fillable = [
        'name', 'slug', 'specialization', 'qualification', 'phone', 'email',
        'image', 'bio', 'experience_years', 'available_days', 'available_from',
        'available_to', 'availability_status', 'consultation_fee', 'is_active',
    ];

    protected $casts = [
        'available_days' => 'array',
        'is_active' => 'boolean',
        'consultation_fee' => 'float',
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

    public function hospitals()
    {
        return $this->belongsToMany(Hospital::class, 'hospital_doctor')
            ->withPivot('department', 'schedule_days')
            ->withTimestamps();
    }

    public function getAvailabilityBadgeClass(): string
    {
        return match ($this->availability_status) {
            'available' => 'bg-success',
            'busy' => 'bg-warning',
            default => 'bg-danger',
        };
    }
}
