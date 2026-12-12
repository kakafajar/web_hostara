<?php

namespace Database\Seeders;

use App\Models\Lead;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoCustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customer = User::updateOrCreate(
            ['email' => 'pelanggan@hostara.id'],
            [
                'name' => 'Rizky Pratama (Demo)',
                'password' => 'PelangganHostara123!',
            ]
        );

        $customer->forceFill([
            'role' => 'customer',
            'is_active' => true,
            'email_verified_at' => now(),
        ])->save();

        Lead::firstOrCreate(
            [
                'user_id' => $customer->id,
                'plan_slug' => 'business',
                'domain' => 'tokodemo.id',
            ],
            [
                'name' => $customer->name,
                'email' => $customer->email,
                'billing_cycle' => 'monthly',
                'quoted_amount_idr' => 35000,
                'consent_at' => now(),
                'status' => 'pending_payment',
                'admin_note' => 'Akun demo pelanggan yang sudah membeli paket Business.',
            ]
        );
    }
}
