<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * DetectedObject Model
 * Syllabus: Models, Eloquent ORM
 *
 * Relationships:
 *   - belongsTo DroneUpload
 *   - hasMany TrajectoryCluster
 */
class DetectedObject extends Model
{
    use HasFactory;

    protected $fillable = [
        'drone_upload_id',
        'object_type',
        'confidence_score',
        'coord_x',
        'coord_y',
        'width',
        'height',
        'metadata',
    ];

    protected $casts = [
        'confidence_score' => 'float',
        'coord_x'          => 'float',
        'coord_y'          => 'float',
        'width'            => 'float',
        'height'           => 'float',
        'metadata'         => 'array',
    ];

    // ────────── Relationships ──────────

    public function droneUpload(): BelongsTo
    {
        return $this->belongsTo(DroneUpload::class);
    }

    public function trajectoryClusters(): HasMany
    {
        return $this->hasMany(TrajectoryCluster::class);
    }

    // ────────── Scopes ──────────

    public function scopeHighConfidence($query, float $threshold = 70.0)
    {
        return $query->where('confidence_score', '>=', $threshold);
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('object_type', $type);
    }
}
