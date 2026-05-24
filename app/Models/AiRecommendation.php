<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiRecommendation extends Model
{
    protected $fillable = [
        'farmer_id', 'land_id', 'crop_type', 'soil_type',
        'season', 'district', 'ndvi_score', 'severity',
        'problem_description', 'ai_response', 'diagnosis',
        'immediate_action', 'fertilizer_advice',
        'yield_impact', 'user_rating', 'status'
    ];

    public function farmer()
    {
        return $this->belongsTo(Farmer::class);
    }

    public function land()
    {
        return $this->belongsTo(Land::class);
    }
}
