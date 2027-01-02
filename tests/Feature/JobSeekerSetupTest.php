<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\AccountSetup;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class JobSeekerSetupTest extends TestCase
{
    use RefreshDatabase;

    private function submit(string $step, mixed $value)
    {
        return $this->post(route('account.setup.store'), ['step' => $step, $step => $value]);
    }

    public function test_job_seeker_completes_one_question_at_a_time(): void
    {
        $user = User::factory()->create(['account_type' => null]);
        $this->actingAs($user);
        $this->submit('cause', 'acquired')->assertRedirect(route('account.setup'));
        $this->get(route('account.setup', ['step' => 'dob']))->assertRedirect(route('account.setup'));

        $answers = [
            'account_type' => 'personal', 'mode' => 'job_seeker', 'name' => 'Juan Cruz', 'sex' => 'male', 'dob' => '1950-10-10',
            'region' => '1300000000', 'area' => '1381300000', 'barangay' => '1381300001', 'street' => null,
            'mobile' => '09123456789', 'nationality' => 'Filipino', 'working_age' => 'yes',
            'disability' => 'yes', 'categories' => ['hearing', 'physical'], 'cause' => 'acquired', 'employment' => 'self_employed',
            'education' => 'college', 'job_preference' => ['industry' => 'construction', 'tasks' => ['Tiling', 'Masonry']], 'work_location' => 'nearby', 'availability' => 'immediately',
            'skills' => 'Wiring', 'experience' => null, 'certificates' => [],
        ];
        foreach ($answers as $step => $value) {
            $this->get(route('account'))->assertRedirect(route('account.setup'));
            $page = $this->get(route('account.setup'))->assertOk()->assertSee(AccountSetup::label($step));
            if ($step === 'working_age') {
                $page->assertSee('Senior age group');
            }
            if ($step === 'barangay') {
                $this->submit('barangay', '0405801001')->assertSessionHasErrors('barangay');
            }
            if ($step === 'working_age') {
                $this->submit($step, 'no')->assertSessionHasErrors($step);
            }
            if ($step === 'categories') {
                $this->submit($step, ['invalid'])->assertSessionHasErrors('categories.0');
            }
            if ($step === 'job_preference') {
                $this->submit($step, ['industry' => 'construction', 'tasks' => ['Shelf Restocking', 'Others']])->assertSessionHasErrors('job_preference.tasks.0');
                $this->submit($step, ['industry' => 'construction'])->assertSessionHasErrors('job_preference.tasks');
            }
            if ($step === 'availability') {
                $page->assertSee('Immediate')->assertSee('Work schedule')->assertDontSee('Within two weeks');
                $this->submit($step, 'flexible')->assertSessionHasErrors($step);
                $this->submit($step, 'work_schedule')->assertRedirect(route('account.setup', ['step' => 'work_schedule']));
                $this->get(route('account.setup'))->assertOk()->assertSee('name="work_schedule[]"', false)
                    ->assertSeeInOrder(['Weekday daytime', 'Weekday evenings', 'Nights', 'Weekends']);
                $this->submit('work_schedule', '')->assertSessionHasErrors('work_schedule');
                $this->submit('work_schedule', 'Monday evenings')->assertSessionHasErrors('work_schedule');
                $this->submit('work_schedule', ['invalid'])->assertSessionHasErrors('work_schedule.0');
                $this->submit('work_schedule', ['weekday_evenings', 'weekends'])->assertSessionHasNoErrors();
            }
            $response = $this->submit($step, $value)->assertSessionHasNoErrors();
            $step === 'certificates'
                ? $response->assertRedirect(route('jobseeker.dashboard'))
                : $response->assertRedirect();
        }

        $this->get(route('jobseeker.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard navigation')
            ->assertSee('aria-controls="dashboard-menu"', false)->assertSee('id="dashboard-menu"', false)
            ->assertDontSee('nav-menu-group', false)
            ->assertSee('<main class="jobseeker-main"></main>', false)
            ->assertSee('Help Center')
            ->assertSee('Juan Cruz');
        $this->get(route('jobseeker.profile'))->assertOk()
            ->assertSee('Juan Cruz')->assertSee('09123456789')->assertSee('Self-employed')
            ->assertSee('Deaf or hard of hearing')->assertSee('Acquired')->assertDontSee('1381300001')
            ->assertSee($user->email)->assertSee('Tiling')->assertSee('Masonry')->assertSee('Nearby')->assertSee('Immediate');
        $this->assertSame($answers, $user->fresh()->setup_answers);
        $this->get(route('jobseeker.profile'))->assertSee(route('jobseeker.resume'))->assertDontSee('Download PDF')
            ->assertSee('View resume')->assertSeeInOrder(['kumplitid jobs', 'pleys huldir'])->assertDontSee('Active jobs')
            ->assertDontSee('aria-label="Profile sections"', false);
        $this->get(route('jobseeker.resume'))->assertOk()->assertSee('Download PDF')->assertSee('Tiling')
            ->assertSee('Wiring')->assertSee($user->email)->assertSee('Filipino')->assertSee('Self-employed')
            ->assertSee('Nearby')->assertSee('Immediate')->assertDontSee('1950-10-10')->assertSee('School history');
        $this->get(route('jobseeker.resume', ['personal' => 1]))->assertOk()->assertSee('1950-10-10')
            ->assertSee('Deaf or hard of hearing')->assertSee(route('jobseeker.resume.download', ['personal' => 1]));
        $download = $this->get(route('jobseeker.resume.download'))->assertOk()->assertDownload('juan-cruz-resume.pdf')
            ->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $download->getContent());
        $this->assertStringNotContainsString('1950-10-10', $user->fresh()->getRawOriginal('setup_answers'));

        $editor = $this->get(route('jobseeker.profile.edit'))->assertOk()->assertSee('Juan Cruz')->assertSee('Save changes');
        $workChanges = [
            'nationality' => 'Canadian', 'education' => 'vocational', 'job_preference' => ['industry' => 'retail', 'tasks' => ['Shelf Restocking', 'Others']],
            'work_location' => 'anywhere', 'availability' => 'work_schedule', 'work_schedule' => ['weekday_evenings', 'weekends'], 'skills' => null, 'experience' => 'Store assistant',
        ];
        foreach (array_keys($workChanges) as $field) {
            $name = match ($field) { 'job_preference' => 'job_preference[industry]', 'work_schedule' => 'work_schedule[]', default => $field };
            $editor->assertSee('name="'.$name.'"', false);
        }
        $this->getJson(route('jobseeker.profile.address', ['region' => '1300000000', 'area' => '1381300000']))
            ->assertOk()->assertJsonPath('city', [])->assertJsonStructure(['barangay' => ['1381300001']]);
        $changes = array_replace($answers, $workChanges, ['name' => 'Updated Name', 'mobile' => '09987654321', 'disability' => 'no', 'mode' => 'employer', 'bio' => 'Residential electrician.']);
        $this->patch(route('jobseeker.profile.update'), array_replace($changes, ['barangay' => '0405801001']))
            ->assertSessionHasErrors('barangay');
        $this->assertSame($answers, $user->fresh()->setup_answers);
        $this->patch(route('jobseeker.profile.update'), $changes)->assertRedirect(route('jobseeker.profile'));
        $user->refresh();
        $this->assertSame('Updated Name', $user->name);
        $this->assertSame('09987654321', $user->mobile);
        $this->assertSame('job_seeker', $user->setup_answers['mode']);
        $this->assertArrayNotHasKey('categories', $user->setup_answers);
        foreach ($workChanges as $field => $value) {
            $this->assertSame($value, $user->setup_answers[$field]);
        }
        $this->get(route('jobseeker.profile'))->assertSee('Updated Name')->assertSee('Residential electrician.')->assertSee('Profile updated.')->assertSee('Weekday evenings, Weekends');
    }

    public function test_profile_photos_and_certificates_are_private_to_the_job_seeker(): void
    {
        Storage::fake('local');
        $user = User::factory()->create(['setup_answers' => ['mode' => 'job_seeker']]);
        $image = fn () => UploadedFile::fake()->createWithContent('image.png', base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+j6V0AAAAASUVORK5CYII='));
        $this->actingAs($user)->post(route('jobseeker.media.store', 'photo'), ['photo' => $image()])
            ->assertRedirect(route('jobseeker.profile'));
        $old = $user->fresh()->setup_answers['photo'];
        $this->post(route('jobseeker.media.store', 'photo'), ['photo' => $image()])->assertSessionHasNoErrors();
        Storage::disk('local')->assertMissing($old);
        $this->post(route('jobseeker.media.store', 'certificates'), ['certificates' => [$image(), $image()]])->assertSessionHasNoErrors();
        $this->actingAs($user->fresh())->get(route('jobseeker.media.show', 'photo'))->assertOk()->assertHeader('Content-Type', 'image/png');
        $url = route('jobseeker.media.show', ['certificates', 0]);
        $this->get($url)->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->get(route('jobseeker.profile'))->assertSee('src="'.$url.'"', false);
        $this->get(route('jobseeker.resume'))->assertOk()->assertSee(route('jobseeker.media.show', 'photo'))
            ->assertSee('Certificates available on request (2).');
        $this->get(route('jobseeker.resume.download'))->assertOk()->assertHeader('Content-Type', 'application/pdf');
        [$first, $second] = $user->fresh()->setup_answers['certificates'];
        $deleteUrl = route('jobseeker.certificates.destroy', basename($first));
        $this->actingAs(User::factory()->create(['setup_answers' => ['mode' => 'job_seeker']]))->get($url)->assertNotFound();
        $this->delete($deleteUrl)->assertNotFound();
        $this->actingAs(User::factory()->create(['setup_answers' => ['mode' => 'employer']]))->get($url)->assertForbidden();
        $this->delete($deleteUrl)->assertForbidden();
        $this->post(route('jobseeker.media.store', 'photo'), ['photo' => $image()])->assertForbidden();
        $this->actingAs($user->fresh())->delete($deleteUrl)->assertRedirect(route('jobseeker.profile').'#certificates');
        $this->delete($deleteUrl)->assertNotFound();
        Storage::disk('local')->assertMissing($first);
        Storage::disk('local')->assertExists($second);
        $this->assertSame([$second], $user->fresh()->setup_answers['certificates']);
    }

    public function test_job_seeker_dashboard_is_the_login_destination(): void
    {
        $user = User::factory()->create([
            'account_type' => 'personal',
            'setup_answers' => ['mode' => 'job_seeker'],
            'setup_completed_at' => now(),
        ]);

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('jobseeker.dashboard'));
        $this->get(route('jobseeker.dashboard'))->assertOk();
    }

    public function test_inline_resume_edits_are_validated_and_scoped_to_the_current_job_seeker(): void
    {
        $user = User::factory()->create(['setup_answers' => ['mode' => 'job_seeker', 'skills' => 'Wiring']]);
        $other = User::factory()->create(['setup_answers' => ['mode' => 'job_seeker']]);
        $url = route('jobseeker.resume.update');
        $fields = ['education_history' => "Technical College\nElectrical Technology\n2020–2023", 'soft' => 'Team communication'];
        $this->patch($url, ['fields' => $fields])->assertRedirect(route('login'));
        $this->actingAs($user)->patch($url, ['fields' => ['mode' => 'employer']])->assertSessionHasErrors('fields');
        $this->patch($url, ['fields' => ['email' => 'invalid']])->assertSessionHasErrors('fields.email');
        $this->patch($url, ['fields' => $fields])->assertRedirect(route('jobseeker.resume'));
        $this->patch($url, ['fields' => ['soft' => '']])->assertSessionHasNoErrors();
        $this->assertSame($fields['education_history'], $user->fresh()->setup_answers['resume_fields']['education_history']);
        $this->assertNull($user->fresh()->setup_answers['resume_fields']['soft']);
        $this->actingAs($user->fresh())->get(route('jobseeker.resume'))->assertSee('Electrical Technology')->assertSee('Wiring')->assertDontSee('Team communication');
        $this->get(route('jobseeker.resume.download'))->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->actingAs($other)->get(route('jobseeker.resume'))->assertDontSee('Electrical Technology');
        $other->setup_answers = ['mode' => 'employer'];
        $other->save();
        $this->patch($url, ['fields' => $fields])->assertForbidden();
    }

    public function test_certificates_accept_multiple_private_files_and_reject_invalid_uploads(): void
    {
        Storage::fake('local');
        $answers = ['account_type' => 'personal', 'mode' => 'job_seeker', 'name' => 'Test Seeker',
            'disability' => 'no', 'region' => '1300000000', 'area' => '1381300000'];
        foreach (AccountSetup::steps($answers) as $step) {
            if ($step !== 'certificates') {
                $answers[$step] ??= 'saved';
            }
        }
        $answers['dob'] = '1990-01-01';
        $user = User::factory()->create(['account_type' => null, 'setup_answers' => $answers]);
        $this->actingAs($user)->get(route('account.setup'))->assertSee('Add another certificate');
        $this->submit('certificates', [UploadedFile::fake()->create('bad.txt', 1, 'text/plain')])
            ->assertSessionHasErrors('certificates.0');
        $this->submit('certificates', [
            UploadedFile::fake()->create('training.pdf', 60, 'application/pdf'),
            UploadedFile::fake()->create('course.pdf', 30, 'application/pdf'),
        ])->assertRedirect(route('jobseeker.dashboard'));
        $paths = $user->fresh()->setup_answers['certificates'];
        $this->assertCount(2, $paths);
        Storage::disk('local')->assertExists($paths);
        $this->assertCount(2, Storage::disk('local')->files('jobseeker-certificates/'.$user->id));
    }

    public function test_job_seeker_dashboard_requires_a_completed_job_seeker_account(): void
    {
        $this->get(route('jobseeker.dashboard'))->assertRedirect(route('login'));
        $this->get(route('jobseeker.profile'))->assertRedirect(route('login'));
        $this->get(route('jobseeker.resume'))->assertRedirect(route('login'));
        $this->get(route('jobseeker.resume.download'))->assertRedirect(route('login'));
        $this->patch(route('jobseeker.profile.update'))->assertRedirect(route('login'));

        $unverified = User::factory()->unverified()->create([
            'account_type' => 'personal',
            'setup_answers' => ['mode' => 'job_seeker'],
            'setup_completed_at' => now(),
        ]);
        $this->actingAs($unverified)->get(route('jobseeker.dashboard'))
            ->assertRedirect(route('verification.notice'));

        $incomplete = User::factory()->create([
            'account_type' => 'personal',
            'setup_answers' => ['mode' => 'job_seeker'],
            'setup_completed_at' => null,
        ]);
        $this->actingAs($incomplete)->get(route('jobseeker.dashboard'))
            ->assertRedirect(route('account.setup'));

        $employer = User::factory()->create([
            'account_type' => 'personal',
            'setup_answers' => ['mode' => 'employer'],
            'setup_completed_at' => now(),
        ]);
        $this->actingAs($employer)->get(route('jobseeker.dashboard'))->assertForbidden();
        $this->get(route('jobseeker.profile'))->assertForbidden();
        $this->get(route('jobseeker.resume'))->assertForbidden();
        $this->get(route('jobseeker.resume.download'))->assertForbidden();
        $this->get(route('jobseeker.profile.edit'))->assertForbidden();
        $this->patch(route('jobseeker.profile.update'))->assertForbidden();
    }

    public function test_legacy_personal_user_resumes_setup_after_login(): void
    {
        $user = User::factory()->create(['setup_completed_at' => null]);
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('account.setup'));
        $this->get('/account')->assertRedirect(route('account.setup'));
        $this->get('/account/setup')->assertSee(AccountSetup::label('mode'));
        $this->submit('account_type', 'company')->assertSessionHasErrors('account_type');
        $this->submit('mode', 'job_seeker')->assertRedirect();
        $this->get('/account/setup')->assertSee($user->name);
        $this->get('/account')->assertRedirect(route('account.setup'));
    }

    public function test_legacy_organization_accounts_must_finish_setup(): void
    {
        foreach (['company', 'institution'] as $type) {
            $user = User::factory()->create(['account_type' => $type, 'setup_completed_at' => null]);
            $this->actingAs($user)->get('/account')->assertRedirect(route('account.setup'));
            $this->get('/account/setup')->assertSee(AccountSetup::label($type.'_name'));
        }
    }

    public function test_provincial_address_and_optional_disclosure(): void
    {
        $user = User::factory()->create(['account_type' => null, 'setup_answers' => [
            'account_type' => 'personal', 'mode' => 'job_seeker', 'name' => 'Test User',
            'sex' => 'female', 'dob' => '1990-01-01', 'mobile' => '09123456789', 'region' => '0400000000', 'area' => '0405800000',
        ]]);
        $this->actingAs($user)->get(route('account.setup'))->assertSee(AccountSetup::label('city'));
        $this->submit('city', '0405801000')->assertRedirect();
        $this->get(route('account.setup'))->assertSee('Bagumbayan');
        $this->submit('region', '1300000000')->assertRedirect();
        $this->assertArrayNotHasKey('area', $user->fresh()->setup_answers);
        $this->submit('area', '0405800000')->assertSessionHasErrors('area');

        $steps = AccountSetup::steps(['account_type' => 'personal', 'mode' => 'job_seeker', 'disability' => 'undisclosed']);
        $this->assertNotContains('categories', $steps);
        $this->assertNotContains('civil_status', $steps);
        $this->assertSame('certificates', end($steps));
    }

    public function test_age_changes_on_the_birthday_in_manila(): void
    {
        Date::setTestNow('2026-12-07 04:00:00 UTC');
        try {
            $this->assertSame(60, AccountSetup::age('1966-12-07'));
            $this->assertSame(59, AccountSetup::age('1966-12-08'));
        } finally {
            Date::setTestNow();
        }
    }
}
