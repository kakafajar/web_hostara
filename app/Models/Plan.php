<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Plan extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'summary',
        'monthly_price',
        'yearly_price',
        'websites_limit',
        'nvme_label',
        'email_limit',
        'ssl_label',
        'backup_label',
        'highlights',
        'is_recommended',
        'badge_label',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'monthly_price' => 'integer',
            'yearly_price' => 'integer',
            'highlights' => 'array',
            'is_recommended' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function toCatalogArray(): array
    {
        return [
            'slug' => $this->slug,
            'name' => $this->name,
            'summary' => $this->summary,
            'monthly_price' => $this->monthly_price,
            'yearly_price' => $this->yearly_price,
            'recommended' => $this->is_recommended,
            'badge' => $this->badge_label,
            'specs' => [
                'websites' => $this->websites_limit,
                'nvme' => $this->nvme_label,
                'email' => $this->email_limit,
                'ssl' => $this->ssl_label,
                'backup' => $this->backup_label,
            ],
            'highlights' => $this->highlights ?? [],
        ];
    }

    /**
     * Mengambil katalog paket aktif dari database, dengan fallback aman ke config/hosting.php.
     */
    public static function getActiveCatalog(): array
    {
        if (Schema::hasTable('plans')) {
            $plans = static::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            if ($plans->isNotEmpty()) {
                return $plans->mapWithKeys(fn (Plan $plan) => [$plan->slug => $plan->toCatalogArray()])->all();
            }
        }

        return config('hosting.plans', []);
    }
}
