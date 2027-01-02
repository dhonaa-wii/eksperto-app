<?php

namespace Tests\Feature;

use App\Models\Industry;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EmployerProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_personal_portrait_is_shared_across_modes_and_the_account_menu(): void
    {
        $disk = Storage::fake('local');
        $user = User::factory()->create(['account_type' => 'personal', 'setup_completed_at' => now(),
            'employer_verification_status' => 'verified']);
        $legacy = 'employer-photos/'.$user->id.'/portrait/previous.png';
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+j6V0AAAAASUVORK5CYII=');
        $disk->put($legacy, $png);
        $user->setup_answers = ['mode' => 'job_seeker', 'completed_modes' => ['job_seeker' => true],
            'employer_media' => ['portrait' => $legacy]];
        $user->save();
        $this->actingAs($user);
        foreach (['jobseeker', 'employer'] as $mode) {
            $url = $mode === 'jobseeker' ? route('jobseeker.media.show', 'photo') : route('employer.photos.show', 'portrait');
            $profile = route($mode.'.profile');
            $this->get($url)->assertOk()->assertHeader('Content-Type', 'image/png');
            $page = $this->get($profile)->assertOk();
            $this->assertSame(2, substr_count($page->getContent(), 'src="'.$url.'"'));
            $this->post($url, ['photo' => UploadedFile::fake()->createWithContent('replacement.png', $png)])
                ->assertRedirect($profile);
            $disk->assertMissing($legacy);
            $legacy = $user->fresh()->setup_answers['photo'];
            $disk->assertExists($legacy);
            $this->actingAs($user->fresh())->post(route($mode === 'jobseeker' ? 'employer.switch' : 'jobseeker.switch'))->assertRedirect();
            $this->actingAs($user->fresh());
        }
        $response = $this->get(route('jobseeker.media.show', 'photo'))->assertOk();
        $this->assertSame(realpath($disk->path($legacy)), $response->baseResponse->getFile()->getRealPath());
        $this->assertCount(1, $disk->allFiles());
    }

    public function test_each_employer_can_update_its_contact_details_and_applicable_organization_fields(): void
    {
        foreach (['individual', 'business', 'company', 'institution'] as $entity) {
            $personal = in_array($entity, ['individual', 'business'], true);
            $type = $personal ? 'personal' : $entity;
            $user = User::factory()->create(['account_type' => $type, 'setup_completed_at' => now(),
                ($personal ? 'employer' : $type).'_verification_status' => 'verified',
                'setup_answers' => ['mode' => 'employer', 'owns_business' => $entity === 'business' ? 'yes' : 'no',
                    $entity.'_name' => 'Original organization', 'street' => 'Original street']]);
            $edit = route('employer.profile.edit');
            $this->actingAs($user)->get($edit)->assertOk()->assertSee('Save changes');
            $url = route('employer.profile.update');
            $data = $user->employerNames() + ['mobile' => '09171234567', 'region' => '1300000000', 'area' => '1381300000',
                'barangay' => '1381300001', 'street' => 'Market Street', 'industry' => 'education',
                'organization_link' => 'https://example.org', 'owns_business' => 'invalid'];
            $this->patch($url, ['barangay' => 'invalid'] + $data)->assertSessionHasErrors('barangay');
            $this->patch($url, $data)->assertRedirect(route('employer.profile'));
            $this->actingAs($user->fresh())->get(route('employer.profile'))->assertSee('Market Street')->assertSee('09171234567');
            $answers = $user->fresh()->setup_answers;
            $this->assertNotSame('invalid', $answers['owns_business']);
            if ($entity === 'business') {
                $this->assertSame('Original street', $answers['street']);
            }
            $this->assertSame('education', $answers['industry']);
            $clear = $this->patch($url, ['industry' => null] + $data);
            if ($entity === 'individual') {
                $clear->assertSessionHasNoErrors();
                $this->assertNull($user->fresh()->setup_answers['industry']);
            } else {
                $clear->assertSessionHasErrors('industry');
            }
            $changes = array_fill_keys(array_keys($user->employerNames()), 'Requested name');
            $admin = User::factory()->create(['is_admin' => true]);
            foreach (['reject', 'verify'] as $decision) {
                $this->actingAs($user->fresh())->patch($url, $changes + $data)->assertRedirect(route(($personal ? 'employer' : $type).'.pending'));
                $this->assertNotSame('Requested name', $user->fresh()->name);
                $this->actingAs($admin)->get(route('admin.applications.show', $user))->assertSee('Requested name changes')->assertSee('Requested name');
                $this->post(route('admin.applications.decide', $user), ['decision' => $decision, 'reason' => 'Check spelling'])->assertRedirect();
                $profile = $this->actingAs($user->fresh())->get(route('employer.profile'))->assertOk();
                if ($decision === 'reject') {
                    $profile->assertSee('Check spelling')->assertDontSee('Requested name');
                } else {
                    $profile->assertSee('Requested name');
                    $this->assertSame($changes, $user->fresh()->employerNames());
                }
            }
        }
    }

    public function test_profile_uses_reviewed_entity_and_scopes_optional_images_to_the_owner(): void
    {
        $disk = Storage::fake('local');
        foreach (['business', 'company', 'institution'] as $entity) {
            $type = $entity === 'business' ? 'personal' : $entity;
            $status = $type === 'personal' ? 'employer' : $type;
            $user = User::factory()->create(['account_type' => $type, 'setup_completed_at' => now(),
                $status.'_verification_status' => 'verified', 'setup_answers' => ['mode' => 'employer',
                    'owns_business' => 'yes', $entity.'_name' => 'Sample Organization', 'industry' => 'education',
                    'organization_link' => 'https://example.org', 'business_permit' => 'private-permit.pdf']]);
            $this->actingAs($user)->get(route('account'))->assertSee(route('employer.profile'));
            $this->get(route('employer.profile'))->assertSee('Sample Organization')->assertSee('Education')
                ->assertSee(ucfirst($entity).' address')->assertSee('https://example.org');
            $this->get(route('employer.profile'))->assertSeeInOrder(['Email address', 'fact_check', $entity === 'institution' ? 'Representative authorization' : 'Business permit', 'Posted jobs'])
                ->assertDontSee('private-permit.pdf')->assertDontSee('Employer profile sections');
            foreach (['portrait', 'cover', 'logo'] as $kind) {
                $url = route('employer.photos.show', $kind);
                $this->get(route('employer.profile'))->assertSee('action="'.$url.'"', false)->assertDontSee('?tab=photos');
                $this->get($url)->assertNotFound();
                $this->post($url, ['photo' => UploadedFile::fake()->create('test.pdf', 10, 'application/pdf')])->assertSessionHasErrors('photo');
                for ($i = 0; $i < 2; $i++) {
                    $photo = UploadedFile::fake()->createWithContent('image.png', base64_decode(
                        'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+j6V0AAAAASUVORK5CYII='
                    ));
                    $this->post($url, ['photo' => $photo])->assertRedirect(route('employer.profile'));
                }
                $this->actingAs($user->fresh())->get($url)->assertOk()->assertHeader('Content-Type', 'image/png');
                $this->assertCount(1, $disk->allFiles($type === 'personal' && $kind === 'portrait' ? 'jobseeker-photo/'.$user->id : 'employer-photos/'.$user->id.'/'.$kind));
            }
        }
    }

    public function test_nonbusiness_and_unauthorized_views_and_uploads(): void
    {
        $url = route('employer.profile');
        $this->get($url)->assertRedirect(route('login'));
        $user = User::factory()->create(['account_type' => 'personal', 'setup_completed_at' => now(),
            'employer_verification_status' => 'verified', 'setup_answers' => ['mode' => 'employer', 'owns_business' => 'no']]);
        $this->actingAs($user)->get($url)->assertSee('Employer address')->assertSee('Verified employer')
            ->assertSeeInOrder(['fact_check', 'Employer identity', 'Posted jobs'])->assertDontSee('Business name');
        $this->get($url)->assertSee('Edit employer photo')->assertDontSee('cover photo')->assertDontSee('Edit business logo');
        $this->get(route('employer.photos.show', 'logo'))->assertForbidden();
        $this->post(route('employer.photos.upload', 'cover'))->assertForbidden();
        $user->setup_answers = ['mode' => 'job_seeker'];
        $user->save();
        $this->get($url)->assertForbidden();
        $this->get(route('employer.profile.edit'))->assertForbidden();
        $this->get(route('employer.profile.address'))->assertForbidden();
        $this->patch($url)->assertForbidden();
        $this->post(route('employer.photos.upload', 'portrait'))->assertForbidden();
    }

    private function employer(array $attributes = [], array $answers = []): User
    {
        return User::factory()->create($attributes + ['account_type' => 'company', 'setup_completed_at' => now(),
            'company_verification_status' => 'verified', 'setup_answers' => $answers + ['company_name' => 'Sample Company',
                'region' => '0300000000', 'area' => '0307700000', 'city' => '0307701000', 'barangay' => '0307701001',
                'street' => 'Private street', 'mobile' => '09171234567', 'business_permit' => 'private-permit.pdf']]);
    }

    private function postJob(User $employer, string $title, array $attributes = []): ServiceRequest
    {
        $job = (new ServiceRequest)->forceFill($attributes + ['user_id' => $employer->id, 'title' => $title,
            'industry_id' => Industry::where('code', 'repair')->value('id'), 'work_setup' => 'onsite',
            'region_code' => '0300000000', 'area_code' => '0307700000', 'city_code' => '0307701000',
            'barangay_code' => '0307701001', 'street' => 'Private street', 'description' => 'Full job description',
            'scheduled_at' => now()->addWeek(), 'price' => 500, 'pay_type' => 'daily']);
        $job->save();

        return $job;
    }

    private function viewers(): array
    {
        return [
            User::factory()->create(['is_admin' => true]),
            User::factory()->create(['account_type' => 'personal', 'setup_completed_at' => now(), 'setup_answers' => ['mode' => 'job_seeker']]),
        ];
    }

    public function test_admins_and_job_seekers_view_an_employer_and_its_jobs_without_editing(): void
    {
        $disk = Storage::fake('local');
        $employer = $this->employer();
        $logo = 'employer-photos/'.$employer->id.'/logo/logo.png';
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+j6V0AAAAASUVORK5CYII=');
        $disk->put($logo, $png);
        $disk->put('service-requests/1/job.png', $png);
        $employer->setup_answers = ['employer_media' => ['logo' => $logo], 'name_review_rejection' => 'Private note'] + $employer->setup_answers;
        $employer->save();
        $photo = ['image_path' => 'service-requests/1/job.png'];
        $newest = $this->postJob($employer, 'Newest job', ['created_at' => now()]);
        $closed = $this->postJob($employer, 'Oldest closed job', $photo + ['status' => 'closed', 'created_at' => now()->subDays(2)]);
        $draft = $this->postJob($employer, 'Hidden draft', $photo + ['status' => 'draft']);
        $other = $this->postJob($this->employer(), 'Other company job');

        foreach ($this->viewers() as $viewer) {
            $this->actingAs($viewer)->get(route('employers.show', $employer))->assertOk()
                ->assertSee('Sample Company')->assertSee('Baler')->assertSee('09171234567')->assertSee('Verified company')
                ->assertSeeInOrder(['Newest job', 'Oldest closed job'])->assertSee(route('employers.jobs.show', [$employer, $newest]))
                ->assertDontSee('Private street')->assertDontSee('private-permit.pdf')->assertDontSee('Private note')
                ->assertDontSee('Hidden draft')->assertDontSee('Other company job')->assertDontSee('Full job description')
                ->assertDontSee(route('employer.profile.edit'))->assertDontSee('Edit company logo')
                ->assertDontSee(route('employer.requests.edit', $newest));
            $this->get(route('employers.photo', [$employer, 'logo']))->assertOk()->assertHeader('Content-Type', 'image/png');
            $this->get(route('employers.photo', [$employer, 'cover']))->assertNotFound();
            foreach ([$newest, $closed] as $job) {
                $this->get(route('employers.jobs.show', [$employer, $job]))->assertOk()->assertSee($job->title)
                    ->assertSee('Full job description')->assertDontSee('Private street')->assertDontSee('Apply');
            }
            $this->get(route('employers.jobs.image', [$employer, $closed]))->assertOk();
            foreach ([$draft, $other] as $job) {
                $this->get(route('employers.jobs.show', [$employer, $job]))->assertNotFound();
                $this->get(route('employers.jobs.image', [$employer, $job]))->assertNotFound();
            }
            $this->patch(route('employer.profile.update'))->assertForbidden();
            $this->post(route('employer.photos.upload', 'logo'))->assertForbidden();
        }
    }

    public function test_the_owner_sees_edit_controls_and_every_published_job(): void
    {
        $employer = $this->employer();
        $open = $this->postJob($employer, 'Open job');
        $closed = $this->postJob($employer, 'Closed job', ['status' => 'closed']);
        $this->postJob($employer, 'Hidden draft', ['status' => 'draft']);
        $this->actingAs($employer)->get(route('employer.profile'))->assertOk()->assertSee('Private street')
            ->assertSeeInOrder(['Closed job', 'Open job'])->assertDontSee('Hidden draft')
            ->assertSee(route('employer.requests.edit', $open))->assertDontSee(route('employer.requests.edit', $closed));
        $this->get(route('employers.show', $employer))->assertRedirect(route('employer.profile'));
        $this->get(route('employers.jobs.show', [$employer, $closed]))->assertOk();
    }

    public function test_employer_pages_are_limited_to_verified_employers_and_allowed_viewers(): void
    {
        $employer = $this->employer();
        $job = $this->postJob($employer, 'Open job');
        $urls = [route('employers.show', $employer), route('employers.photo', [$employer, 'logo']),
            route('employers.jobs.show', [$employer, $job]), route('employers.jobs.image', [$employer, $job])];
        foreach ($urls as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
        foreach ($urls as $url) {
            $this->actingAs($this->employer())->get($url)->assertForbidden();
        }
        [$admin, $seeker] = $this->viewers();
        $this->actingAs($seeker)->get(route('employers.show', $admin))->assertNotFound();
        $employer->forceFill(['company_verification_status' => 'pending'])->save();
        foreach ($urls as $url) {
            $this->get($url)->assertNotFound();
        }
    }

    public function test_job_lists_show_the_logo_of_an_organization_and_the_photo_of_an_individual(): void
    {
        $disk = Storage::fake('local');
        $company = $this->employer();
        $company->setup_answers = ['employer_media' => ['logo' => 'employer-photos/'.$company->id.'/logo/logo.png',
            'portrait' => 'employer-photos/'.$company->id.'/portrait/me.png']] + $company->setup_answers;
        $company->save();
        $individual = User::factory()->create(['account_type' => 'personal', 'setup_completed_at' => now(),
            'employer_verification_status' => 'verified', 'setup_answers' => ['mode' => 'employer', 'owns_business' => 'no']]);
        $photo = 'jobseeker-photo/'.$individual->id.'/me.png';
        $disk->put($photo, 'image');
        $individual->setup_answers = ['photo' => $photo] + $individual->setup_answers;
        $individual->save();
        $this->postJob($company, 'Company job');
        $this->postJob($individual, 'Individual job');

        $this->actingAs($this->viewers()[1])->get(route('jobseeker.jobs.index', ['industry' => 'all']))->assertOk()
            ->assertSee('src="'.route('employers.photo', [$company, 'logo']).'"', false)
            ->assertDontSee(route('employers.photo', [$company, 'portrait']))
            ->assertSee('src="'.route('employers.photo', [$individual, 'portrait']).'"', false);
    }

    public function test_viewers_reach_profiles_from_their_own_lists(): void
    {
        $employer = $this->employer();
        $this->postJob($employer, 'Open job');
        $pending = $this->employer(['company_verification_status' => 'pending'], ['company_name' => 'Pending Company']);
        [$admin, $seeker] = $this->viewers();
        $this->actingAs($seeker)->get(route('jobseeker.jobs.index', ['industry' => 'all']))->assertSee(route('employers.show', $employer))->assertSee('Verified employer')
            ->assertSee('storefront')->assertDontSee('Posted by');
        $this->get(route('employers.show', $pending))->assertNotFound();
        $this->actingAs($admin)->get(route('admin.dashboard', ['review' => 'accounts', 'type' => 'company']))->assertOk()
            ->assertSee('Pending Company')->assertDontSee('Sample Company')->assertDontSee('View profile')
            ->assertSeeInOrder(['<span>Account types</span>', '<span class="review-count">1<'], false);
        $verified = route('admin.accounts.verified', ['type' => 'company']);
        $this->get($verified)->assertOk()->assertSee('Verified accounts')->assertSee('Sample Company')->assertDontSee('Pending Company')
            ->assertSee('href="'.route('employers.show', $employer).'" target="_blank"', false);
        $this->actingAs($seeker)->get($verified)->assertForbidden();
        $this->actingAs($admin)->get(route('admin.applications.show', $pending))->assertOk()
            ->assertSee('Pending Company')->assertDontSee('View profile');
        $this->get(route('employers.show', $pending))->assertOk()->assertSee('Pending Company')
            ->assertSee('Under review.')->assertDontSee('Verified company');
        $returned = $this->employer(['company_verification_status' => 'returned']);
        $this->get(route('employers.show', $returned))->assertNotFound();
    }
}
