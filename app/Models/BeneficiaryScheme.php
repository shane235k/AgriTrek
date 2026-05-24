<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class BeneficiaryScheme extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'scheme_name', 'description', 'eligibility_criteria',
        'amount', 'subsidy_amount', 'last_date', 'is_active',
    ];

    protected $casts = [
        'last_date'   => 'date',
        'is_active'   => 'boolean',
        'amount'      => 'decimal:2',
        'subsidy_amount' => 'decimal:2',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['scheme_name', 'amount'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    /**
     * A BeneficiaryScheme has many Farmers.
     */
    public function farmers(): BelongsToMany
    {
        return $this->belongsToMany(Farmer::class, 'farmer_schemes', 'scheme_id', 'farmer_id')
                    ->withPivot('status', 'applied_date', 'approved_date')
                    ->withTimestamps()
                    ->using(FarmerScheme::class);
    }
}
