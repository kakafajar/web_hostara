<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = config('hosting.plans', []);
        $order = 1;

        foreach ($plans as $plan) {
            Plan::updateOrCreate(
                ['slug' => $plan['slug']],
                [
                    'name' => $plan['name'],
                    'summary' => $plan['summary'],
                    'monthly_price' => (int) $plan['monthly_price'],
                    'yearly_price' => (int) $plan['yearly_price'],
                    'websites_limit' => $plan['specs']['websites'] ?? '-',
                    'nvme_label' => $plan['specs']['nvme'] ?? '-',
                    'email_limit' => $plan['specs']['email'] ?? '-',
                    'ssl_label' => $plan['specs']['ssl'] ?? '-',
                    'backup_label' => $plan['specs']['backup'] ?? '-',
                    'highlights' => $plan['highlights'] ?? [],
                    'is_recommended' => (bool) ($plan['recommended'] ?? false),
                    'badge_label' => $plan['badge'] ?? null,
                    'is_active' => true,
                    'sort_order' => $order++,
                ]
            );
        }
    }
}
