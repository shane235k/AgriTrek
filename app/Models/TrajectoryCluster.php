<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * TrajectoryCluster Model
 * Syllabus: Models, Eloquent ORM, MongoDB Integration (optional)
 *
 * Relationships:
 *   - belongsTo DetectedObject
 */
class TrajectoryCluster extends Model
{
    use HasFactory;

    protected $fillable = [
        'detected_object_id',
        'object_type',
        'trajectory_path',
        'speed',
        'direction',
        'cluster_id',
        'cluster_type',
        'center_lat',
        'center_lng',
        'point_count',
        'notes',
    ];

    protected $casts = [
        'trajectory_path' => 'array',
        'speed'           => 'float',
        'center_lat'      => 'float',
        'center_lng'      => 'float',
        'point_count'     => 'integer',
        'cluster_id'      => 'integer',
    ];

    // ────────── Relationships ──────────

    public function detectedObject(): BelongsTo
    {
        return $this->belongsTo(DetectedObject::class);
    }

    // ────────── Helpers ──────────

    /**
     * Get color code for each cluster type (for map markers).
     */
    public function getClusterColorAttribute(): string
    {
        return match ($this->cluster_type) {
            'Pest Hotspot'           => '#ef4444',
            'Irrigation Hotspot'     => '#3b82f6',
            'Repeated Tractor Route' => '#f59e0b',
            'Animal Intrusion Zone'  => '#8b5cf6',
            default                  => '#6b7280',
        };
    }
}
