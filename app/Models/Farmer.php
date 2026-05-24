<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Farmer extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'unique_farmer_id',
        'full_name',
        'father_name',
        'phone',
        'email',
        'gender',
        'date_of_birth',
        'aadhaar_number',
        'profile_photo',
        'address',
        'village',
        'district',
        'state',
        'pincode',
        'latitude',
        'longitude',
        'farming_experience',
        'primary_crop',
        'farming_type',
        'annual_income',
        'registration_status',
        'verification_status',
        'sustainability_score'
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'annual_income' => 'decimal:2',
        'sustainability_score' => 'integer',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['full_name', 'phone', 'aadhaar_number', 'verification_status', 'registration_status'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    /**
     * A Farmer has many Lands.
     */
    public function lands(): HasMany
    {
        return $this->hasMany(Land::class);
    }

    /**
     * A Farmer belongs to many BeneficiarySchemes.
     */
    public function schemes(): BelongsToMany
    {
        return $this->belongsToMany(BeneficiaryScheme::class, 'farmer_schemes', 'farmer_id', 'scheme_id')
                    ->withPivot('status', 'applied_date', 'approved_date')
                    ->withTimestamps()
                    ->using(FarmerScheme::class);
    }

    /**
     * A Farmer has many Documents.
     */
    public function documents(): HasMany
    {
        return $this->hasMany(FarmerDocument::class);
    }

    /**
     * A Farmer has many Internal Activity Logs.
     */
    public function internalLogs(): HasMany
    {
        return $this->hasMany(FarmerActivityLog::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(FarmTask::class);
    }
}
