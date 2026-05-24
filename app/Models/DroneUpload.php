<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * DroneUpload Model
 * Syllabus: Models, Eloquent ORM, File Uploads
 *
 * Relationships:
 *   - belongsTo Farmer
 *   - belongsTo Land
 *   - hasMany DetectedObject
 */
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class DroneUpload extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'farmer_id',
        'land_id',
        'file_path',
        'file_type',
        'original_filename',
        'file_size',
        'notes',
        'status',
        'upload_date',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['farmer_id', 'land_id', 'original_filename', 'status'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    protected $casts = [
        'upload_date' => 'datetime',
        'file_size'   => 'integer',
    ];

    // ────────── Relationships ──────────

    public function farmer(): BelongsTo
    {
        return $this->belongsTo(Farmer::class);
    }

    public function land(): BelongsTo
    {
        return $this->belongsTo(Land::class);
    }

    public function detectedObjects(): HasMany
    {
        return $this->hasMany(DetectedObject::class);
    }

    // ────────── Accessors ──────────

    /**
     * Human-readable file size.
     */
    public function getFileSizeFormattedAttribute(): string
    {
        $bytes = $this->file_size ?? 0;
        if ($bytes >= 1048576) return round($bytes / 1048576, 2) . ' MB';
        if ($bytes >= 1024)    return round($bytes / 1024, 2) . ' KB';
        return $bytes . ' B';
    }

    /**
     * Returns the full public URL for the file.
     */
    public function getFileUrlAttribute(): string
    {
        return asset('storage/' . $this->file_path);
    }
}
