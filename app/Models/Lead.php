<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = [
        'name',
        'email',
        'plan_slug',
        'billing_cycle',
        'quoted_amount_idr',
        'domain',
        'consent_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'consent_at' => 'datetime',
            'quoted_amount_idr' => 'integer',
        ];
    }
}
