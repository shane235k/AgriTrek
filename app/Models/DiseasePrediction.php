<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DiseasePrediction extends Model
{
    protected $fillable = [
        'user_id',
        'land_id',
        'crop_type',
        'ndvi_score',
        'humidity',
        'temperature',
        'rainfall',
        'soil_type',
        'predicted_disease',
        'outbreak_probability',
        'pest_risk_level',
        'severity_level',
        'ai_recommendation',
        'prevention_steps',
    ];

    protected $casts = [
        'ndvi_score' => 'decimal:2',
        'humidity' => 'decimal:2',
        'temperature' => 'decimal:2',
        'rainfall' => 'decimal:2',
        'outbreak_probability' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function land(): BelongsTo
    {
        return $this->belongsTo(Land::class);
    }
}
