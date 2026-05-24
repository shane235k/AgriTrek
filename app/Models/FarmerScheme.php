<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class FarmerScheme extends Pivot
{
    protected $table = 'farmer_schemes';

    protected $fillable = [
        'farmer_id', 'scheme_id', 'status', 
        'applied_date', 'approved_date'
    ];
}
