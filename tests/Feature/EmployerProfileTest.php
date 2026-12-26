<?php

namespace Tests\Feature;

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
            $this->get(route('employer.profile', ['tab' => 'verification']))->assertSee('Verified '.$entity)->assertDontSee('private-permit.pdf');
            $this->get(route('employer.profile', ['tab' => 'photos']))->assertRedirect(route('employer.profile'));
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
        $this->actingAs($user)->get($url)->assertSee('Employer address')->assertSee('Verified employer')->assertDontSee('Business name');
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
}
