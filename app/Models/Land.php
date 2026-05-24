<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Land extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'farmer_id',
        'khasra_number',
        'parcel_id',
        'area_in_acres',
        'land_type',
        'status',
        'primary_crop',
        'ndvi_score',
        'ndvi_alerted',
        'document_expiry',
        'survey_number',
        'soil_type',
        'irrigation_type',
        'current_crop',
        'ownership_document',
        'longitude',
        'latitude',
        'image_path',
        'crop_types',
        'crop_count',
        'exact_crops',
    ];

    protected $casts = [
        'ndvi_score' => 'decimal:2',
        'ndvi_alerted' => 'boolean',
        'document_expiry' => 'date',
    ];

    /**
     * A Land has many Drone Uploads.
     * Syllabus: Eloquent ORM Relationships
     */
    public function droneUploads(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\DroneUpload::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['farmer_id', 'khasra_number', 'area_in_acres', 'land_type', 'longitude', 'latitude'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    /**
     * A Land belongs to a Farmer.
     */
    public function farmer(): BelongsTo
    {
        return $this->belongsTo(Farmer::class);
    }

    public function telemetries(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(LandTelemetry::class);
    }

    public function harvestLogs(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(HarvestLog::class);
    }

    public function alerts(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(FarmAlert::class);
    }
}
