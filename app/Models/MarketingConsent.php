<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MarketingConsent extends Model
{
    protected $fillable = [
        'consent_type',
        'name',
        'email',
        'phone',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
