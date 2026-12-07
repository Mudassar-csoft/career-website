<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadConfirmation extends Model
{
    protected $fillable = [
        'token_hash',
        'email',
        'phone',
        'lead_type',
        'payload',
        'ip_address',
        'expires_at',
        'processing_at',
        'confirmed_at',
    ];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'expires_at' => 'datetime',
            'processing_at' => 'datetime',
            'confirmed_at' => 'datetime',
        ];
    }
}
