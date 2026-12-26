<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserSessionTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_sign_in_view_their_account_and_log_out(): void
    {
        $user = User::factory()->create();

        $this->get('/account')->assertRedirect(route('login'));
        $this->get('/login')->assertOk()->assertSee('Email address');
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('account'));
        $this->assertAuthenticatedAs($user);
        $this->get('/account')->assertOk()->assertSee($user->email);
        $this->get('/login')->assertRedirect(route('account'));
        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_incorrect_password_leaves_the_visitor_signed_out(): void
    {
        $user = User::factory()->create();
        $this->from('/login')->post('/login', ['email' => $user->email, 'password' => 'incorrect'])
            ->assertRedirect('/login')->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
