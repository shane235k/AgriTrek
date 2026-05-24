<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trajectory extends Model
{
    use HasFactory;

    protected $fillable = [
        'land_id', 'drone_id', 'pilot_name', 'flight_date',
        'duration', 'altitude', 'speed', 'status',
        'ndvi_score', 'coverage_area', 'weather', 'notes',
        'images', 'path_file', 'trajectory_points'
    ];

    protected $casts = [
        'images' => 'array',
        'trajectory_points' => 'array',
        'flight_date' => 'datetime',
    ];

    public function land()
    {
        return $this->belongsTo(Land::class);
    }
}
