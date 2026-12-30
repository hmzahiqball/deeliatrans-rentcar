<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    protected $fillable = [
        'vehicle_type',
        'license_plate',
        'color',
        'current_km',
        'status',
        'latest_canvas_json',
        'latest_canvas_image_path',
        'latest_health_notes',
    ];

    protected function casts(): array
    {
        return [
            'latest_canvas_json' => 'array',
            'current_km' => 'integer',
        ];
    }

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }

    public function healthLogs(): HasMany
    {
        return $this->hasMany(VehicleHealthLog::class)->latest();
    }

    public function unresolvedHealthLogs(): HasMany
    {
        return $this->hasMany(VehicleHealthLog::class)->where('is_resolved', false)->latest();
    }
}
