<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\Plan;
use App\Models\User;
use Database\Seeders\PlanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => 'admin', 'is_active' => true])->save();

        return $user;
    }

    public function test_guest_and_customer_cannot_access_admin_routes(): void
    {
        $this->get('/admin')->assertRedirect('/login');

        $customer = User::factory()->create();
        $this->actingAs($customer)->get('/admin')->assertStatus(403);
        $this->actingAs($customer)->get('/admin/plans')->assertStatus(403);
        $this->actingAs($customer)->get('/admin/customers')->assertStatus(403);
        $this->actingAs($customer)->get('/admin/orders')->assertStatus(403);
    }

    public function test_admin_can_view_dashboard_and_manage_plan_pricing(): void
    {
        $this->seed(PlanSeeder::class);
        $admin = $this->createAdmin();

        $this->actingAs($admin)->get('/admin')->assertStatus(200)->assertSee('Ringkasan Admin');
        $this->actingAs($admin)->get('/admin/plans')->assertStatus(200)->assertSee('Starter');

        $starter = Plan::where('slug', 'starter')->firstOrFail();

        $this->actingAs($admin)->put("/admin/plans/{$starter->id}", [
            'name' => 'Starter',
            'slug' => 'starter',
            'summary' => 'Paket awal terbaru',
            'monthly_price' => 15000,
            'yearly_price' => 180000,
            'websites_limit' => '1 Website',
            'nvme_label' => '2 GB NVMe',
            'email_limit' => '2 Akun Email',
            'ssl_label' => 'Ya (SSL Standar)',
            'backup_label' => 'Belum ditetapkan',
            'highlights_text' => "1 Website aktif\n2 GB NVMe",
            'is_active' => '1',
            'sort_order' => 1,
        ])->assertRedirect('/admin/plans');

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Rp15.000');

        $customer = User::factory()->create();
        $this->actingAs($customer)->postJson('/leads', [
            'name' => 'Pelanggan Uji',
            'email' => 'uji@contoh.id',
            'plan_slug' => 'starter',
            'billing_cycle' => 'monthly',
            'consent' => true,
        ])->assertStatus(201)->assertJson([
            'quoted_amount_idr' => 15000,
        ]);
    }

    public function test_admin_can_toggle_customer_status_and_inactive_customer_cannot_login(): void
    {
        $admin = $this->createAdmin();
        $customer = User::factory()->create([
            'email' => 'nonaktif@contoh.id',
            'password' => 'rahasia123',
        ]);

        $this->actingAs($admin)
            ->patch("/admin/customers/{$customer->id}/toggle-status")
            ->assertRedirect();

        $this->assertFalse($customer->fresh()->is_active);

        $this->postJson('/login', [
            'email' => 'nonaktif@contoh.id',
            'password' => 'rahasia123',
        ])->assertStatus(403)
            ->assertJson(['authenticated' => false]);

        // Admin tidak boleh menonaktifkan akun sendiri
        $this->actingAs($admin)
            ->patch("/admin/customers/{$admin->id}/toggle-status")
            ->assertSessionHas('error');

        $this->assertTrue($admin->fresh()->is_active);
    }

    public function test_admin_can_update_order_status_and_note(): void
    {
        $admin = $this->createAdmin();
        $customer = User::factory()->create();
        $order = Lead::create([
            'user_id' => $customer->id,
            'name' => $customer->name,
            'email' => $customer->email,
            'plan_slug' => 'business',
            'billing_cycle' => 'monthly',
            'quoted_amount_idr' => 35000,
            'consent_at' => now(),
            'status' => 'new',
        ]);

        $this->actingAs($admin)
            ->patch("/admin/orders/{$order->id}", [
                'status' => 'contacted',
                'admin_note' => 'Sudah dikirim detail tagihan via email.',
            ])->assertRedirect();

        $this->assertDatabaseHas('leads', [
            'id' => $order->id,
            'status' => 'contacted',
            'admin_note' => 'Sudah dikirim detail tagihan via email.',
        ]);
    }
}
