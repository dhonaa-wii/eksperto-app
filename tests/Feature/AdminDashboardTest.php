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
        $this->get('/admin/dashboard')->assertOk()->assertSee('Admin dashboard')
            ->assertSee('aria-controls="admin-menu"', false)->assertSee('id="admin-menu"', false);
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

    public function test_employer_accounts_menu_marks_the_current_list(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true, 'account_type' => null]));
        $group = '/<details class="nav-menu-group" name="nav-menu-groups"\s+open\s*>/';
        $pending = route('admin.dashboard', ['review' => 'accounts']);
        $verified = route('admin.accounts.verified');

        $home = $this->get(route('admin.dashboard'))->assertOk()
            ->assertSeeInOrder(['class="nav-menu-group"', 'Employer accounts', $pending, 'Pending review', $verified, 'Verified'], false);
        $this->assertDoesNotMatchRegularExpression($group, $home->getContent());

        foreach ([[$pending, 'Pending review', 'Pending review'], [$verified, 'Verified', 'Verified accounts']] as [$url, $label, $heading]) {
            $page = $this->get($url)->assertOk()->assertSee('<h1 id="queue-heading">'.$heading.'</h1>', false);
            $this->assertMatchesRegularExpression($group, $page->getContent());
            $this->assertSame(2, preg_match_all('/href="'.preg_quote($url, '/').'"\s+aria-current="page"\s*>'.$label.'</', $page->getContent()));
        }
    }
}
