<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WeatherLog extends Model
{
    protected $fillable = [
        'district', 'latitude', 'longitude', 'temperature', 'humidity',
        'rainfall', 'rain_probability', 'uv_index', 'wind_speed', 'pressure',
        'cloud_coverage', 'weather_condition', 'weather_icon', 'sunrise_at',
        'sunset_at', 'risk_level', 'crop_risk_score', 'forecast_data',
        'ai_insights', 'recorded_at',
    ];

    protected $casts = [
        'forecast_data' => 'array',
        'ai_insights' => 'array',
        'sunrise_at' => 'datetime',
        'sunset_at' => 'datetime',
        'recorded_at' => 'datetime',
        'temperature' => 'decimal:2',
        'humidity' => 'decimal:2',
        'rainfall' => 'decimal:2',
        'rain_probability' => 'decimal:2',
        'uv_index' => 'decimal:2',
        'wind_speed' => 'decimal:2',
        'pressure' => 'decimal:2',
        'crop_risk_score' => 'decimal:2',
    ];

    public function alerts(): HasMany
    {
        return $this->hasMany(WeatherAlert::class, 'district', 'district');
    }
}
