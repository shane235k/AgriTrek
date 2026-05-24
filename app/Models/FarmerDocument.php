<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FarmerDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'farmer_id',
        'document_type',
        'document_path',
        'expiry_date',
        'verification_status',
        'uploaded_at'
    ];

    protected $casts = [
        'expiry_date' => 'date',
        'uploaded_at' => 'datetime'
    ];

    public function farmer(): BelongsTo
    {
        return $this->belongsTo(Farmer::class);
    }
}
