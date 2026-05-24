<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class YieldPrediction extends Model
{
    protected $fillable = [
        'user_id', 'land_id', 'crop_type', 'soil_type', 'ndvi_score',
        'weather_condition', 'irrigation_type', 'land_area',
        'expected_yield', 'estimated_profit', 'risk_level', 'ai_summary'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function land()
    {
        return $this->belongsTo(Land::class);
    }
}
