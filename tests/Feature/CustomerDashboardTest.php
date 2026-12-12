<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CustomerDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_customer_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/dashboard/profile')->assertRedirect('/login');
    }

    public function test_customer_sees_only_their_own_orders(): void
    {
        $customerA = User::factory()->create();
        $customerB = User::factory()->create();

        Lead::create([
            'user_id' => $customerA->id,
            'name' => $customerA->name,
            'email' => $customerA->email,
            'plan_slug' => 'business',
            'billing_cycle' => 'monthly',
            'quoted_amount_idr' => 35000,
            'domain' => 'milik-a.id',
            'consent_at' => now(),
            'status' => 'new',
        ]);

        Lead::create([
            'user_id' => $customerB->id,
            'name' => $customerB->name,
            'email' => $customerB->email,
            'plan_slug' => 'professional',
            'billing_cycle' => 'yearly',
            'quoted_amount_idr' => 780000,
            'domain' => 'milik-b.id',
            'consent_at' => now(),
            'status' => 'active',
        ]);

        $this->actingAs($customerA)
            ->get('/dashboard')
            ->assertStatus(200)
            ->assertSee('milik-a.id')
            ->assertDontSee('milik-b.id');
    }

    public function test_customer_can_update_profile_and_password(): void
    {
        $customer = User::factory()->create([
            'name' => 'Nama Lama',
            'password' => 'password123',
        ]);

        $this->actingAs($customer)
            ->patch('/dashboard/profile', ['name' => 'Nama Baru'])
            ->assertRedirect('/dashboard/profile');

        $this->assertSame('Nama Baru', $customer->fresh()->name);

        $this->actingAs($customer)
            ->patch('/dashboard/password', [
                'current_password' => 'password123',
                'password' => 'passwordbaru123',
                'password_confirmation' => 'passwordbaru123',
            ])->assertRedirect('/dashboard/profile');

        $this->assertTrue(Hash::check('passwordbaru123', $customer->fresh()->password));
    }

    public function test_admin_customers_list_only_shows_users_who_ordered_a_package(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin', 'is_active' => true])->save();

        $onlyRegistered = User::factory()->create(['name' => 'Hanya Daftar']);
        $buyer = User::factory()->create(['name' => 'Pembeli Paket']);

        Lead::create([
            'user_id' => $buyer->id,
            'name' => $buyer->name,
            'email' => $buyer->email,
            'plan_slug' => 'starter',
            'billing_cycle' => 'monthly',
            'quoted_amount_idr' => 10000,
            'consent_at' => now(),
            'status' => 'new',
        ]);

        $this->actingAs($admin)
            ->get('/admin/customers')
            ->assertStatus(200)
            ->assertSee('Pembeli Paket')
            ->assertDontSee('Hanya Daftar');
    }

    public function test_customer_can_submit_renewal_and_view_maintenance_panel(): void
    {
        $customer = User::factory()->create();
        $order = Lead::create([
            'user_id' => $customer->id,
            'name' => $customer->name,
            'email' => $customer->email,
            'plan_slug' => 'personal',
            'billing_cycle' => 'monthly',
            'quoted_amount_idr' => 20000,
            'domain' => 'blogku.id',
            'consent_at' => now(),
            'status' => 'active',
        ]);

        $this->actingAs($customer)
            ->get('/dashboard/renew')
            ->assertStatus(200)
            ->assertSee('Perpanjang Paket Hosting');

        $this->actingAs($customer)
            ->post('/dashboard/renew', [
                'order_id' => $order->id,
                'billing_cycle' => 'yearly',
            ])->assertRedirect('/dashboard');

        $this->assertDatabaseHas('leads', [
            'user_id' => $customer->id,
            'plan_slug' => 'personal',
            'billing_cycle' => 'yearly',
            'quoted_amount_idr' => 240000,
            'domain' => 'blogku.id',
            'status' => 'new',
        ]);

        $this->actingAs($customer)
            ->get('/dashboard/panel')
            ->assertStatus(200)
            ->assertSee('Sedang Maintenance');
    }
}
