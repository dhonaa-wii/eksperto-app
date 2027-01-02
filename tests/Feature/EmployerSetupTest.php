<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EmployerSetupTest extends TestCase
{
    use RefreshDatabase;

    private function seeker(): User
    {
        return User::factory()->create(['account_type' => 'personal', 'setup_completed_at' => now(),
            'setup_answers' => ['mode' => 'job_seeker', 'mobile' => '09123456789', 'street' => 'Sample Street']]);
    }

    private function photo(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('photo.png', base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+j6V0AAAAASUVORK5CYII='
        ));
    }

    public function test_business_owner_submits_private_documents_and_switches_only_after_approval(): void
    {
        Storage::fake('local');
        $user = $this->seeker();
        $setup = route('employer.setup');
        $this->actingAs($user)->post(route('employer.switch'))->assertRedirect($setup);
        $this->get($setup)->assertSee('Do you own a business?');
        $this->post($setup, ['step' => 'owns_business', 'owns_business' => 'yes'])->assertRedirect($setup);
        $this->post($setup, ['step' => 'id_photo', 'id_photo' => $this->photo()])->assertRedirect($setup);
        foreach (['business_name' => 'Sample Store', 'industry' => 'retail', 'business_region' => '1300000000', 'business_area' => '1381300000', 'business_barangay' => '1381300001', 'business_street' => 'Market Street', 'organization_link' => null] as $step => $answer) {
            $page = $this->get($setup)->assertOk()->assertSee('name="'.$step.'"', false);
            if (in_array($step, ['industry', 'business_region', 'business_area', 'business_barangay'], true)) {
                $page->assertSee('<select', false);
                $this->post($setup, ['step' => $step, $step => 'invalid'])->assertSessionHasErrors($step);
            }
            $this->post($setup, ['step' => $step, $step => $answer])->assertSessionHasNoErrors();
        }
        $this->get($setup)->assertSee('Upload your business permit');
        $this->post($setup, ['step' => 'business_permit', 'business_permit' => UploadedFile::fake()->create('permit.pdf', 100, 'application/pdf')])->assertSessionHasNoErrors();
        $this->get($setup)->assertSee('holding a valid ID');
        $this->post($setup, ['step' => 'id_photo', 'id_photo' => $this->photo()])->assertSessionHasNoErrors();
        $this->get($setup)->assertSee('Under review');
        $this->post($setup, ['step' => 'id_photo', 'id_photo' => $this->photo()])->assertRedirect($setup);
        $this->assertSame('Sample Street', $user->fresh()->setup_answers['street']);
        $this->assertCount(2, Storage::disk('local')->allFiles());
        $this->post(route('employer.switch'))->assertRedirect($setup);
        $this->get(route('jobseeker.dashboard'))->assertOk();
        $url = route('admin.applications.document', [$user, 'id_photo']);
        $this->get($url)->assertForbidden();
        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->get(route('admin.dashboard', ['review' => 'accounts', 'type' => 'personal']))->assertOk()->assertSee('Personal employers')
            ->assertSee('Business name')->assertSee('Sample Store')->assertSee($user->name)
            ->assertSee(now('Asia/Manila')->format('M j, Y'))->assertDontSee('Sample Street');
        $this->get(route('admin.applications.show', $user))->assertOk()->assertSee('Market Street')->assertSee('<img src="'.$url.'"', false);
        $this->get($url)->assertOk()->assertHeader('Content-Type', 'image/png')
            ->assertHeader('Content-Disposition', 'inline; filename=id_photo.png');
        $this->post(route('admin.applications.decide', $user), ['decision' => 'verify', 'revision' => 0,
            'items' => array_map(fn () => ['status' => 'ok'], \App\Support\EmployerApplication::parts($user->fresh()))])->assertSessionHasNoErrors()->assertRedirect();
        $this->actingAs($user->fresh())->post(route('employer.switch'))->assertRedirect(route('employer.dashboard'));
        $this->actingAs($user->fresh())->get(route('account'))->assertSee('Employer mode');
        $this->get(route('jobseeker.dashboard'))->assertForbidden();
        $this->post(route('jobseeker.switch'))->assertRedirect(route('jobseeker.dashboard'));
        $this->actingAs($user->fresh())->post(route('employer.switch'))->assertRedirect(route('employer.dashboard'));
        $this->assertSame('09123456789', $user->fresh()->setup_answers['mobile']);
    }

    public function test_non_owner_only_uploads_an_id_photo_and_can_see_a_rejection(): void
    {
        Storage::fake('local');
        $user = $this->seeker();
        $setup = route('employer.setup');
        $this->actingAs($user)->post($setup, ['step' => 'owns_business', 'owns_business' => 'no'])->assertRedirect();
        $this->get($setup)->assertSee('Optional.');
        $this->post($setup, ['step' => 'industry'])->assertSessionHasNoErrors();
        $this->get($setup)->assertSee('holding a valid ID')->assertDontSee('Upload your business permit');
        $this->post($setup, ['step' => 'id_photo', 'id_photo' => UploadedFile::fake()->create('file.pdf', 100, 'application/pdf')])->assertSessionHasErrors('id_photo');
        $this->post($setup, ['step' => 'id_photo', 'id_photo' => $this->photo()])->assertSessionHasNoErrors();
        $this->assertCount(1, Storage::disk('local')->allFiles());
        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->get(route('admin.applications.document', [$user, 'business_permit']))->assertNotFound();
        $this->post(route('admin.applications.decide', $user), ['decision' => 'reject', 'revision' => 0,
            'items' => ['id_photo' => ['status' => 'problem', 'reasons' => ['other'], 'other' => 'ID is unreadable.']]])->assertRedirect();
        $this->actingAs($user->fresh())->post(route('employer.switch'))->assertRedirect($setup);
        $this->get($setup)->assertSee('ID is unreadable.');
        $this->get(route('jobseeker.dashboard'))->assertOk();
    }

    public function test_admin_can_review_a_pending_employer_when_local_email_verification_is_disabled(): void
    {
        $applicant = $this->seeker();
        $applicant->forceFill([
            'email_verified_at' => null,
            'employer_verification_status' => 'pending',
            'setup_answers' => $applicant->setup_answers + ['owns_business' => 'no', 'employer_submitted_at' => now()->toIso8601String()],
        ])->save();
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $details = route('admin.applications.show', $applicant);
        $this->get($details)->assertNotFound();

        config(['auth.email_verification_required' => false]);
        $this->get(route('admin.dashboard', ['review' => 'accounts']))->assertOk()->assertSee($details);
        $this->get($details)->assertOk()->assertSee($applicant->name);
    }

    public function test_employer_setup_requires_a_verified_completed_job_seeker(): void
    {
        $url = route('employer.setup');
        $this->post($url)->assertRedirect(route('login'));
        $this->actingAs(User::factory()->unverified()->create())->get($url)->assertRedirect(route('verification.notice'));
        $this->actingAs(User::factory()->create(['setup_completed_at' => null]))->post($url)->assertRedirect(route('account.setup'));
        $this->actingAs(User::factory()->create(['is_admin' => true]))->post($url)->assertForbidden();
        $this->actingAs(User::factory()->create(['account_type' => 'company', 'company_verification_status' => 'verified']))->post($url)->assertForbidden();
    }
}
