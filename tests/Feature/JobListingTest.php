<?php

namespace Tests\Feature;

use App\Enums\RequestStatus;
use App\Models\Industry;
use App\Models\ServiceRequest;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class JobListingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // 2027-03-01 08:00 in the Philippines.
        Carbon::setTestNow(Carbon::parse('2027-03-01 00:00:00', 'UTC'));
    }

    private function account(array $answers = [], array $attributes = []): User
    {
        return User::factory()->create($attributes + ['account_type' => 'personal', 'setup_completed_at' => now(),
            'setup_answers' => $answers + ['mode' => 'job_seeker', 'region' => '0300000000', 'area' => '0307700000',
                'city' => '0307701000', 'work_location' => 'nearby',
                'job_preference' => ['industry' => 'repair', 'tasks' => ['Plumbing', 'Others']]]]);
    }

    private function job(string $title, string $task = 'Plumbing', array $attributes = [], string $industry = 'repair'): ServiceRequest
    {
        $industryId = Industry::where('code', $industry)->value('id');
        $job = (new ServiceRequest)->forceFill($attributes + ['user_id' => User::factory()->create()->id, 'title' => $title,
            'industry_id' => $industryId, 'work_setup' => 'onsite', 'region_code' => '0300000000', 'area_code' => '0307700000',
            'city_code' => '0307701000', 'barangay_code' => '0307701001', 'street' => 'Private street',
            'scheduled_at' => '2027-03-05 09:00:00', 'price' => 500, 'pay_type' => 'daily']);
        $job->save();
        $job->jobTasks()->sync(Task::where('industry_id', $industryId)->where('name', $task)->pluck('id'));

        return $job;
    }

    public function test_recommended_jobs_and_industry_filter(): void
    {
        $this->job('Other task', 'Electrical Work', ['scheduled_at' => '2027-03-02 09:00:00']);
        $this->job('Far plumbing', 'Plumbing', ['region_code' => '1300000000', 'area_code' => '1381300000',
            'city_code' => null, 'barangay_code' => null, 'scheduled_at' => '2027-03-02 09:00:00']);
        $this->job('Near plumbing', 'Plumbing', ['description' => '<b>Bring a wrench</b>']);
        $this->job('Shop helper', 'Shelf Restocking', [], 'retail');

        $this->actingAs($this->account())->get(route('jobseeker.jobs.index'))->assertOk()
            ->assertSeeInOrder(['Near plumbing', 'Far plumbing', 'Other task'])->assertDontSee('Shop helper')
            ->assertSee('Matches your preferred tasks')->assertSee('₱500.00 per day')
            ->assertSee('Baler, Aurora')->assertDontSee('Private street')->assertDontSee('<b>Bring a wrench</b>', false)
            ->assertSee('<p class="job-row-description">&lt;b&gt;Bring a wrench&lt;/b&gt;</p>', false)->assertDontSee('<dt>Description</dt>', false);
        $this->get(route('jobseeker.jobs.index', ['industry' => 'all']))->assertOk()
            ->assertSee('All jobs (4)')->assertSee('Near plumbing')->assertSee('Shop helper');
        $this->get(route('jobseeker.jobs.index', ['industry' => 'retail']))->assertOk()
            ->assertSee('Shop helper')->assertDontSee('Near plumbing');
        $this->get(route('jobseeker.jobs.index', ['industry' => 'pets']))->assertOk()->assertSee('No open jobs in this industry right now.');
        $this->get(route('jobseeker.jobs.index', ['industry' => 'unknown']))->assertNotFound();
        $this->get(route('jobseeker.jobs.index').'?industry[]=retail')->assertNotFound();

        $this->actingAs($this->account(['job_preference' => null]))->get(route('jobseeker.jobs.index'))
            ->assertOk()->assertSee('Choose a preferred industry')->assertDontSee('Near plumbing');
    }

    public function test_all_jobs_lists_the_latest_post_first(): void
    {
        $this->job('Published last from a draft', 'Plumbing', ['published_at' => now(), 'scheduled_at' => '2027-03-09 09:00:00']);
        $this->job('Oldest post', 'Plumbing', ['published_at' => now()->subDays(2), 'scheduled_at' => '2027-03-02 09:00:00']);
        $this->job('Middle post', 'Plumbing', ['published_at' => now()->subDay(), 'scheduled_at' => '2027-03-03 09:00:00']);
        $this->job('No publish date', 'Plumbing', ['published_at' => null, 'scheduled_at' => '2027-03-02 08:00:00']);

        $this->actingAs($this->account())->get(route('jobseeker.jobs.index', ['industry' => 'all']))->assertOk()
            ->assertSeeInOrder(['Published last from a draft', 'Middle post', 'Oldest post', 'No publish date']);
    }

    public function test_the_map_shows_the_exact_pin_but_not_the_street(): void
    {
        $pin = ['latitude' => 15.758812, 'longitude' => 121.562234];
        $employer = User::factory()->create(['account_type' => 'company', 'setup_completed_at' => now(),
            'setup_answers' => ['company_name' => 'Pin Company'], 'company_verification_status' => 'verified']);
        $job = $this->job('Pinned job', 'Plumbing', $pin + ['user_id' => $employer->id]);
        $this->actingAs($this->account());
        foreach ([route('jobseeker.jobs.index'), route('employers.jobs.show', [$employer, $job])] as $page) {
            $this->get($page)->assertOk()->assertSee('data-latitude="15.758812" data-longitude="121.562234"', false)
                ->assertSee('data-open-map', false)->assertDontSee('Private street');
        }

        $job->forceFill(['latitude' => null, 'longitude' => null])->save();
        $this->get(route('jobseeker.jobs.index'))->assertOk()
            ->assertSee('data-boundary="[[[[15.7', false)->assertDontSee('data-latitude', false)->assertDontSee('Private street');
        $job->forceFill(['barangay_code' => null])->save();
        $this->get(route('jobseeker.jobs.index'))->assertOk()->assertSee('Pinned job')->assertDontSee('data-open-map', false);
        $job->forceFill($pin + ['work_setup' => 'online'])->save();
        $this->get(route('jobseeker.jobs.index'))->assertOk()->assertSee('Pinned job')->assertDontSee('data-open-map', false);
    }

    public function test_only_available_jobs_from_other_accounts_are_listed_with_their_photos(): void
    {
        Storage::fake('local')->put('service-requests/1/job.png', 'image');
        $photo = ['image_path' => 'service-requests/1/job.png'];
        $seeker = $this->account();
        $open = $this->job('Open job', 'Plumbing', $photo);
        $old = $this->job('Old post', 'Plumbing', ['region_code' => null, 'location' => 'Exact typed address']);
        // 07:30 PHT is past at 08:00 PHT even though it is later than the current UTC time.
        $hidden = [
            $this->job('Draft job', 'Plumbing', $photo + ['status' => RequestStatus::Draft]),
            $this->job('Closed job', 'Plumbing', $photo + ['status' => RequestStatus::Closed]),
            $this->job('Started job', 'Plumbing', $photo + ['scheduled_at' => '2027-03-01 07:30:00']),
            $this->job('Own job', 'Plumbing', $photo + ['user_id' => $seeker->id]),
        ];

        $page = $this->actingAs($seeker)->get(route('jobseeker.jobs.index', ['industry' => 'all']))->assertOk()
            ->assertSee($open->title)->assertSee(route('jobseeker.jobs.image', $open))
            ->assertSee($old->title)->assertDontSee('Exact typed address')->assertSee('All jobs (2)');
        $this->get(route('jobseeker.jobs.image', $open))->assertOk();
        foreach ($hidden as $job) {
            $page->assertDontSee($job->title);
            $this->get(route('jobseeker.jobs.image', $job))->assertNotFound();
        }
    }

    public function test_cards_show_how_long_ago_a_job_was_published(): void
    {
        $this->job('Just posted', 'Plumbing', ['published_at' => now()->subSeconds(20)]);
        $this->job('Hours old', 'Plumbing', ['published_at' => now()->subHour(), 'created_at' => now()->subDays(9)]);
        $this->job('Days old', 'Plumbing', ['published_at' => now()->subDays(3)]);

        $this->actingAs($this->account())->get(route('jobseeker.jobs.index', ['industry' => 'all']))->assertOk()
            ->assertSee('Posted just now')->assertSee('Posted 1 hour ago')->assertSee('Posted 3 days ago')
            ->assertSee('Mar 1, 2027 · 7:00 AM (PHT)')->assertDontSee('Posted 1 week ago');
    }

    public function test_job_seekers_bookmark_available_jobs_and_filter_them(): void
    {
        $seeker = $this->account();
        $saved = $this->job('Saved job');
        $this->job('Other job');
        $closed = $this->job('Closed job', 'Plumbing', ['status' => RequestStatus::Closed]);
        $filter = route('jobseeker.jobs.index', ['industry' => 'bookmarked']);
        $this->actingAs($seeker)->get($filter)->assertOk()->assertSee('No bookmarked jobs');

        $this->putJson(route('jobseeker.jobs.bookmark', $saved))->assertNoContent();
        $this->from($filter)->put(route('jobseeker.jobs.bookmark', $saved))->assertRedirect($filter);
        $this->putJson(route('jobseeker.jobs.bookmark', $closed))->assertNotFound();
        $this->assertDatabaseCount('job_bookmarks', 1);
        $this->get($filter)->assertSee('Saved job')->assertSee('aria-pressed="true"', false)->assertDontSee('Other job');

        $this->actingAs($this->account())->get($filter)->assertDontSee('Saved job');
        $this->deleteJson(route('jobseeker.jobs.bookmark.destroy', $saved))->assertNoContent();
        $this->assertDatabaseHas('job_bookmarks', ['user_id' => $seeker->id, 'service_request_id' => $saved->id]);

        $saved->forceFill(['status' => RequestStatus::Closed])->save();
        $this->actingAs($seeker)->get($filter)->assertDontSee('Saved job');
        $this->deleteJson(route('jobseeker.jobs.bookmark.destroy', $saved))->assertNoContent();
        $this->assertDatabaseCount('job_bookmarks', 0);
    }

    public function test_only_job_seekers_can_open_listings(): void
    {
        $job = $this->job('Open job');
        $urls = [route('jobseeker.jobs.index'), route('jobseeker.jobs.image', $job)];
        foreach ($urls as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
        $this->put(route('jobseeker.jobs.bookmark', $job))->assertRedirect(route('login'));
        $denied = [
            $this->account(['mode' => 'employer'], ['employer_verification_status' => 'verified']),
            $this->account([], ['account_type' => 'company', 'company_verification_status' => 'verified']),
        ];
        foreach ($denied as $user) {
            foreach ($urls as $url) {
                $this->actingAs($user)->get($url)->assertForbidden();
            }
            $this->put(route('jobseeker.jobs.bookmark', $job))->assertForbidden();
            $this->delete(route('jobseeker.jobs.bookmark.destroy', $job))->assertForbidden();
        }
        $this->actingAs($this->account([], ['setup_completed_at' => null]))->get($urls[0])->assertRedirect(route('account.setup'));
    }
}
