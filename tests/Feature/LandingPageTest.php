<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_renders_catalog_and_sections(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Hostara');
        $response->assertSee('Onlinekan Ide Besarmu dengan Hosting yang Tepat');
        $response->assertSee('Starter');
        $response->assertSee('Personal');
        $response->assertSee('Business');
        $response->assertSee('Professional');
        $response->assertSee('Rekomendasi');
        $response->assertSee('Login');
        $response->assertSee('Register');
        $response->assertSee('href="#hosting"', false);
        $response->assertSee('href="#domain"', false);
        $response->assertSee('href="#fitur"', false);
        $response->assertSee('href="#faq"', false);
    }

    public function test_domain_check_returns_honest_not_configured_status_in_mvp(): void
    {
        Config::set('hosting.features.domain_api_enabled', false);

        $response = $this->getJson('/domain/check?name=usahaku&extension=.id');

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'not_configured',
                'domain' => 'usahaku.id',
            ]);
    }

    public function test_domain_check_validates_invalid_input(): void
    {
        $response = $this->getJson('/domain/check?name=invalid domain!&extension=.xyz');

        $response->assertStatus(422)
            ->assertJson([
                'status' => 'error',
            ]);
    }

    public function test_user_can_register_login_and_logout(): void
    {
        $registerResponse = $this->postJson('/register', [
            'name' => 'Siti Aminah',
            'email' => 'siti@contoh.id',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $registerResponse->assertStatus(201)
            ->assertJson([
                'authenticated' => true,
                'user' => [
                    'name' => 'Siti Aminah',
                    'email' => 'siti@contoh.id',
                ],
            ]);

        $this->assertAuthenticated();

        $this->postJson('/logout')
            ->assertStatus(200)
            ->assertJson(['authenticated' => false]);

        $this->assertGuest();

        $this->postJson('/login', [
            'email' => 'siti@contoh.id',
            'password' => 'salah1234',
        ])->assertStatus(422)
            ->assertJson(['authenticated' => false]);

        $this->postJson('/login', [
            'email' => 'siti@contoh.id',
            'password' => 'rahasia123',
        ])->assertStatus(200)
            ->assertJson(['authenticated' => true]);

        $this->assertAuthenticated();
    }

    public function test_guest_cannot_submit_lead_without_login(): void
    {
        $response = $this->postJson('/leads', [
            'name' => 'Tamu',
            'email' => 'tamu@contoh.id',
            'plan_slug' => 'starter',
            'billing_cycle' => 'monthly',
            'consent' => true,
        ]);

        $response->assertStatus(401);
    }

    public function test_lead_submission_calculates_price_from_server_catalog(): void
    {
        Config::set('hosting.features.lead_storage_enabled', true);
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/leads', [
            'name' => 'Budi Santoso',
            'email' => 'budi@contoh.id',
            'plan_slug' => 'business',
            'billing_cycle' => 'yearly',
            'domain' => 'tokobudi.id',
            'consent' => true,
            'quoted_amount_idr' => 1,
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'saved' => true,
                'plan_name' => 'Business',
                'billing_cycle' => 'yearly',
                'quoted_amount_idr' => 420000,
            ]);

        $this->assertDatabaseHas('leads', [
            'email' => 'budi@contoh.id',
            'plan_slug' => 'business',
            'billing_cycle' => 'yearly',
            'quoted_amount_idr' => 420000,
            'domain' => 'tokobudi.id',
            'status' => 'new',
        ]);
    }

    public function test_lead_submission_rejects_invalid_plan_and_missing_consent(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/leads', [
            'name' => 'Sari',
            'email' => 'sari@contoh.id',
            'plan_slug' => 'enterprise-fake',
            'billing_cycle' => 'monthly',
            'consent' => false,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['plan_slug', 'consent']);
    }

    public function test_lead_submission_returns_503_when_storage_disabled(): void
    {
        Config::set('hosting.features.lead_storage_enabled', false);
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/leads', [
            'name' => 'Andi',
            'email' => 'andi@contoh.id',
            'plan_slug' => 'starter',
            'billing_cycle' => 'monthly',
            'consent' => true,
        ]);

        $response->assertStatus(503)
            ->assertJson([
                'saved' => false,
            ]);
    }

    public function test_lead_submission_is_rate_limited(): void
    {
        Config::set('hosting.features.lead_storage_enabled', true);
        $user = User::factory()->create();

        for ($i = 0; $i < 10; $i++) {
            $this->actingAs($user)->postJson('/leads', [
                'name' => 'Penguji',
                'email' => "penguji{$i}@contoh.id",
                'plan_slug' => 'starter',
                'billing_cycle' => 'monthly',
                'consent' => true,
            ])->assertStatus(201);
        }

        $this->actingAs($user)->postJson('/leads', [
            'name' => 'Penguji',
            'email' => 'penguji11@contoh.id',
            'plan_slug' => 'starter',
            'billing_cycle' => 'monthly',
            'consent' => true,
        ])->assertStatus(429);
    }
}
