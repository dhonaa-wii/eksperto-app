<?php

namespace Tests\Feature;

use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ServiceRequestTest extends TestCase
{
    use RefreshDatabase;

    private function employer(): User
    {
        return User::factory()->create(['account_type' => 'personal', 'setup_completed_at' => now(),
            'setup_answers' => ['mode' => 'employer', 'owns_business' => 'yes', 'business_street' => 'Registered street'],
            'employer_verification_status' => 'verified']);
    }

    public function test_publish_edit_and_owner_only_request_pages(): void
    {
        $disk = Storage::fake('local');
        $owner = $this->employer();
        $this->actingAs($owner)->get(route('employer.requests.create'))->assertOk()->assertSee('Registered street');
        $values = ['job_preference' => ['industry' => 'household', 'tasks' => ['Gardening', 'Grass Cutting']],
            'location' => 'Job street', 'scheduled_at' => '2027-01-05T10:30', 'price' => '1350.50', 'description' => 'Trim the lawn.'];
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+j6V0AAAAASUVORK5CYII=');
        $index = route('employer.requests.index');
        $this->post($index, $values + ['image' => UploadedFile::fake()->createWithContent('lawn.png', $png)])
            ->assertSessionHasNoErrors()->assertRedirect($index);
        $post = ServiceRequest::sole();
        $this->assertSame($values['job_preference']['tasks'], $post->tasks);
        $this->assertSame('Registered street', $owner->fresh()->setup_answers['business_street']);
        $this->get($index)->assertOk()->assertSee('Job street')->assertSee('1,350.50')->assertSee('View applicants');
        $this->get(route('employer.requests.edit', $post))->assertOk()->assertSee('Trim the lawn.');
        $this->get(route('employer.requests.applicants', $post))->assertOk()->assertSee('No applicants yet.');
        $this->get(route('employer.requests.image', $post))->assertOk();
        $this->actingAs($this->employer())->get($index)->assertDontSee('Job street');
        foreach (['edit', 'applicants', 'image'] as $page) {
            $this->get(route('employer.requests.'.$page, $post))->assertNotFound();
        }
        $this->patch(route('employer.requests.update', $post), $values)->assertNotFound();
        $this->actingAs($owner)->patch(route('employer.requests.update', $post), ['remove_image' => '1', 'location' => 'Revised street'] + $values)
            ->assertSessionHasNoErrors()->assertRedirect($index);
        $disk->assertMissing($post->image_path);
        $this->assertSame('Revised street', $post->fresh()->location);
    }

    public function test_invalid_task_price_description_schedule_and_upload_are_rejected(): void
    {
        $this->actingAs($this->employer())->post(route('employer.requests.store'), [
            'job_preference' => ['industry' => 'household', 'tasks' => ['Software Testing']],
            'location' => '', 'scheduled_at' => 'invalid', 'description' => str_repeat('a', 1001),
            'price' => '0', 'image' => [UploadedFile::fake()->create('one.pdf')],
        ])->assertSessionHasErrors(['job_preference.tasks.0', 'location', 'description', 'scheduled_at', 'price', 'image']);
        $this->assertDatabaseCount('service_requests', 0);
    }

    public function test_only_employers_with_dashboard_access_can_publish(): void
    {
        $url = route('employer.requests.store');
        $this->post($url)->assertRedirect(route('login'));
        $seeker = $this->employer();
        $seeker->forceFill(['setup_answers' => ['mode' => 'job_seeker']])->save();
        $this->actingAs($seeker)->post($url)->assertForbidden();
        foreach (['company', 'institution'] as $type) {
            $user = User::factory()->create(['account_type' => $type, 'setup_completed_at' => now(),
                $type.'_verification_status' => 'pending']);
            $this->actingAs($user)->post($url)->assertRedirect(route($type.'.pending'));
            $user->forceFill([$type.'_verification_status' => 'verified'])->save();
            $this->actingAs($user)->get(route('employer.requests.create'))->assertOk();
        }
    }
}
