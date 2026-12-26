<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_verified_admin_lands_on_the_dashboard_after_login(): void
    {
        $admin = User::factory()->create(['is_admin' => true, 'account_type' => null]);
        $this->get('/account/setup')->assertRedirect(route('login'));
        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
        $this->get('/admin/dashboard')->assertOk()->assertSee('Admin dashboard');
        $this->get('/account/setup')->assertRedirect(route('admin.dashboard'));
        $this->post('/account/setup', ['step' => 'account_type', 'account_type' => 'personal'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertNull($admin->fresh()->account_type);
    }

    public function test_dashboard_restricts_guest_regular_and_unverified_accounts(): void
    {
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get('/admin/dashboard')->assertForbidden();
        $this->actingAs(User::factory()->unverified()->create(['is_admin' => true]))
            ->get('/admin/dashboard')->assertRedirect(route('verification.notice'));
    }
}
