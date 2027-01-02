<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\VerifyEmailCode;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Laravel\Socialite\Two\User as GoogleUser;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    private function details(): array
    {
        return [
            'name' => 'Juan Cruz', 'email' => 'juan@example.test', 'mobile' => '+63 912 345 6789',
            'account_type' => 'personal', 'terms' => '1',
            'password' => 'Long-Pass123', 'password_confirmation' => 'Long-Pass123',
        ];
    }

    public function test_registration_verification_and_resend(): void
    {
        Notification::fake();
        $this->get('/register')->assertOk()->assertSee('Continue with Google')->assertDontSee('name="password"', false)->assertDontSee('name="account_type"', false)->assertDontSee('name="mobile"', false);
        $this->post('/register', ['email' => 'juan@example.test'])->assertRedirect(route('register.password'));
        $this->assertDatabaseCount('users', 0);
        $this->get('/register/password')->assertOk()->assertSee('Create your password')->assertDontSee('name="mobile"', false);
        $this->post('/register/password', $this->details())->assertRedirect(route('verification.notice'));
        $user = User::sole();
        $this->assertAuthenticatedAs($user);
        $this->assertTrue(Hash::check('Long-Pass123', $user->password));
        $this->assertNull($user->account_type);
        $this->assertNull($user->mobile);
        $this->post('/account/setup', $this->details())->assertRedirect(route('verification.notice'));
        $this->assertNotNull($user->terms_accepted_at);
        $this->get('/account')->assertRedirect(route('verification.notice'));
        $this->get('/email/verify')->assertOk()->assertSee('Six-digit verification code');
        $first = Notification::sent($user, VerifyEmailCode::class)->sole();
        $this->assertMatchesRegularExpression('/^\d{6}$/', $first->code);
        $this->travel(11)->minutes();
        $this->post('/email/verify', ['code' => $first->code])->assertSessionHasErrors('code');
        $this->post('/email/verification-notification')->assertRedirect();
        $this->post('/email/verification-notification')->assertTooManyRequests();
        $code = Notification::sent($user, VerifyEmailCode::class)->last()->code;
        $this->post('/email/verify', ['code' => $code])->assertRedirect(route('account.setup'));
        $this->assertTrue($user->fresh()->hasVerifiedEmail());
        $this->assertNull($user->fresh()->verification_digest);
        $this->get('/account')->assertRedirect(route('account.setup'));
        $this->get('/account/setup')->assertOk()->assertSee('What type of account')->assertDontSee('name="mobile"', false);
        $this->post('/account/setup', ['step' => 'account_type', 'account_type' => 'admin'])->assertSessionHasErrors('account_type');
        foreach (['account_type' => 'personal', 'mode' => 'employer', 'name' => 'Juan Cruz'] as $step => $value) {
            $this->post('/account/setup', ['step' => $step, $step => $value])->assertRedirect();
        }
        foreach (['mobile' => $this->details()['mobile'], 'owns_business' => 'no', 'industry' => null, 'region' => '1300000000',
            'area' => '1381300000', 'barangay' => '1381300001', 'street' => null] as $step => $value) {
            $this->post('/account/setup', ['step' => $step, $step => $value])->assertSessionHasNoErrors();
        }
        \Illuminate\Support\Facades\Storage::fake('local');
        $photo = \Illuminate\Http\UploadedFile::fake()->createWithContent('id.png', base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+j6V0AAAAASUVORK5CYII='
        ));
        $this->post('/account/setup', ['step' => 'id_photo', 'id_photo' => $photo])->assertRedirect(route('employer.pending'));
        $this->get(route('employer.profile'))->assertRedirect(route('employer.pending'));
        $this->get(route('employer.pending'))->assertOk();
        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->post(route('admin.applications.decide', $user), ['decision' => 'verify', 'revision' => 0,
                'items' => array_map(fn () => ['status' => 'ok'], \App\Support\EmployerApplication::parts($user->fresh()))])->assertRedirect();
        $this->actingAs($user->fresh());
        $this->get(route('employer.dashboard'))->assertOk()->assertSee('Employer Dashboard')
            ->assertSee(route('employer.profile'))->assertSee('Switch to Job Seeker');
        $this->get(route('employer.profile'))->assertOk()->assertSee($user->email)->assertSee('Juan Cruz')->assertSee('Verified employer')->assertSee('Employer address');
        $this->get(route('jobseeker.profile'))->assertForbidden();
        $this->assertSame('personal', $user->fresh()->account_type);
        $this->get('/account')->assertOk();
        $this->post(route('jobseeker.switch'))->assertRedirect(route('account.setup'));
        $this->actingAs($user->fresh())->get(route('account.setup'))->assertOk()
            ->assertSee('Switched to Job Seeker')->assertSee('name="sex"', false)->assertSee('Back to Employer');
        $this->post(route('account.setup.store'), ['step' => 'sex', 'sex' => 'male'])->assertSessionHasNoErrors();
        $this->post(route('account.setup.return-employer'))->assertRedirect(route('employer.dashboard'));
        $this->actingAs($user->fresh())->get(route('employer.dashboard'))->assertOk()->assertSee('Switched to Employer');
        $this->assertSame('employer', $user->fresh()->setup_answers['mode']);
        $this->post(route('account.setup.return-employer'))->assertForbidden();
        $this->post(route('jobseeker.switch'))->assertRedirect(route('account.setup'));
        $this->actingAs($user->fresh())->get(route('account.setup'))->assertOk()->assertSee('name="dob"', false);
        $this->assertSame('job_seeker', $user->fresh()->setup_answers['mode']);
        foreach ([
            'sex' => 'male', 'dob' => '1990-01-01',
            'region' => '1300000000', 'area' => '1381300000', 'barangay' => '1381300001', 'street' => null,
            'nationality' => 'Filipino', 'working_age' => 'yes', 'disability' => 'no',
            'employment' => 'self_employed', 'education' => 'vocational', 'job_preference' => ['industry' => 'construction', 'tasks' => ['Carpentry']],
            'work_location' => 'anywhere', 'availability' => 'work_schedule', 'work_schedule' => ['weekday_evenings'], 'skills' => null, 'experience' => null, 'certificates' => [],
        ] as $step => $value) {
            $response = $this->post(route('account.setup.store'), ['step' => $step, $step => $value])->assertSessionHasNoErrors();
        }
        $response->assertRedirect(route('jobseeker.dashboard'));
        $this->post(route('employer.switch'))->assertRedirect(route('employer.dashboard'));
        $this->actingAs($user->fresh())->get(route('employer.dashboard'))->assertOk()->assertSee('Switched to Employer');
        $this->actingAs($user->fresh())->post(route('jobseeker.switch'))->assertRedirect(route('jobseeker.dashboard'));
        $this->assertSame('1381300001', $user->fresh()->setup_answers['barangay']);
    }

    public function test_return_to_employer_is_refused_without_a_verified_employer_mode(): void
    {
        $user = User::factory()->create(['account_type' => 'personal', 'setup_completed_at' => null,
            'setup_answers' => ['account_type' => 'personal', 'mode' => 'job_seeker', 'completed_modes' => ['employer' => true]],
            'employer_verification_status' => 'pending']);
        $this->actingAs($user)->get(route('account.setup'))->assertOk()->assertDontSee('Back to Employer');
        $this->post(route('account.setup.return-employer'))->assertForbidden();
        $this->assertSame('job_seeker', $user->fresh()->setup_answers['mode']);
        $this->assertNull($user->fresh()->setup_completed_at);
    }

    public function test_development_registration_skips_email_until_verification_is_enabled_again(): void
    {
        config(['auth.email_verification_required' => false]);
        Notification::fake();
        $this->get('/account/setup')->assertRedirect(route('login'));
        $this->post('/register', ['email' => 'juan@example.test'])->assertRedirect(route('register.password'));
        $this->post('/register/password', $this->details())->assertRedirect(route('account.setup'));
        $this->get('/account/setup')->assertOk();
        $this->post('/email/verification-notification')->assertRedirect(route('account'));
        Notification::assertNothingSent();
        $this->assertFalse(User::sole()->hasVerifiedEmail());

        config(['auth.email_verification_required' => true]);
        $this->get('/account/setup')->assertRedirect(route('verification.notice'));
        $this->get('/email/verify')->assertOk();
    }

    public function test_invalid_registration_creates_no_account(): void
    {
        $this->post('/register/password', $this->details())->assertRedirect(route('register'));
        $this->post('/register', ['email' => 'invalid'])->assertSessionHasErrors('email');
        $this->post('/register', ['email' => 'juan@example.test'])->assertRedirect(route('register.password'));
        $this->post('/register/password', array_merge($this->details(), [
            'password' => 'weak', 'terms' => false,
        ]))->assertSessionHasErrors(['password', 'terms']);
        $this->assertDatabaseCount('users', 0);
    }

    private function googleProfile(): GoogleUser
    {
        config(['services.google.client_id' => 'test-id', 'services.google.client_secret' => 'test-secret']);
        return (new GoogleUser)->setRaw(['email_verified' => true])->map([
            'id' => 'google-subject', 'email' => 'juan@example.test', 'name' => 'Juan Cruz',
        ]);
    }

    public function test_google_registration_binds_provider_identity_and_supports_returning_login(): void
    {
        Notification::fake();
        $profile = $this->googleProfile();
        Socialite::shouldReceive('driver->user')->twice()->andReturn($profile);
        $this->get('/auth/google/callback?code=test')->assertRedirect(route('register.password'));
        $data = $this->details();
        unset($data['password'], $data['password_confirmation']);
        $data['email'] = 'different@example.test';
        $this->post('/register/password', $data)->assertRedirect(route('verification.notice'));
        $user = User::sole();
        $this->assertSame('juan@example.test', $user->email);
        $this->assertSame('google-subject', $user->google_id);
        $this->post('/logout');
        $this->get('/auth/google/callback?code=test')->assertRedirect(route('verification.notice'));
        $this->assertAuthenticatedAs($user);
        $this->get('/account')->assertRedirect(route('verification.notice'));
    }

    public function test_google_does_not_implicitly_link_an_existing_email(): void
    {
        $user = User::factory()->create(['email' => 'juan@example.test']);
        $profile = $this->googleProfile();
        Socialite::shouldReceive('driver->user')->twice()->andReturn($profile);
        $this->get('/auth/google/callback?code=test')->assertSessionHasErrors('google');
        $this->assertGuest();
        $this->assertNull($user->fresh()->google_id);
        $this->actingAs($user)->withSession(['google_link_user' => $user->id])
            ->get('/auth/google/callback?code=test')->assertRedirect(route('account'));
        $this->assertSame('google-subject', $user->fresh()->google_id);
    }

    public function test_google_rejects_invalid_state_and_unverified_email(): void
    {
        $profile = $this->googleProfile()->setRaw(['email_verified' => false]);
        Socialite::shouldReceive('driver->user')->once()->andThrow(new InvalidStateException);
        $this->get('/auth/google/callback?code=test')->assertSessionHasErrors('google');
        Socialite::shouldReceive('driver->user')->once()->andReturn($profile);
        $this->get('/auth/google/callback?code=test')->assertSessionHasErrors('google');
        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_password_reset_uses_an_emailed_single_use_token(): void
    {
        Notification::fake();
        $user = User::factory()->create();
        $this->post('/forgot-password', ['email' => $user->email])->assertSessionHas('status');
        $token = Notification::sent($user, ResetPassword::class)->sole()->token;
        $data = ['email' => $user->email, 'token' => $token, 'password' => 'New-Pass123', 'password_confirmation' => 'New-Pass123'];
        $this->post('/reset-password', $data)->assertRedirect(route('login'));
        $this->assertTrue(Hash::check('New-Pass123', $user->fresh()->password));
        $this->post('/reset-password', $data)->assertSessionHasErrors('email');
    }
}
