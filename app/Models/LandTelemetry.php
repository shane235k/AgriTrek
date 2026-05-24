<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandTelemetry extends Model
{
    protected $fillable = [
        'land_id', 'nitrogen_level', 'phosphorus_level', 'potassium_level',
        'performance_score', 'health_score', 'moisture_level', 'pesticide_use', 'planting_date'
    ];

    protected $casts = [
        'planting_date' => 'date',
    ];

    public function land()
    {
        return $this->belongsTo(Land::class);
    }
}
