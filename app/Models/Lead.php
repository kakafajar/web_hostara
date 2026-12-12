<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lead extends Model
{
    public const STATUSES = [
        'new' => 'Baru',
        'contacted' => 'Dihubungi',
        'pending_payment' => 'Menunggu Bayar',
        'active' => 'Aktif',
        'closed' => 'Selesai',
    ];

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'plan_slug',
        'billing_cycle',
        'quoted_amount_idr',
        'domain',
        'consent_at',
        'status',
        'admin_note',
    ];

    protected function casts(): array
    {
        return [
            'consent_at' => 'datetime',
            'quoted_amount_idr' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
