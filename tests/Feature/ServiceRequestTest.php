<?php

namespace Tests\Feature;

use App\Enums\RequestStatus;
use App\Enums\WorkSetup;
use App\Models\Industry;
use App\Models\ServiceRequest;
use App\Models\Skill;
use App\Models\Task;
use App\Models\User;
use App\Support\Industries;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ServiceRequestTest extends TestCase
{
    use RefreshDatabase;

    private const REGION = '0300000000';
    private const AURORA = '0307700000';
    private const BALER = '0307701000';
    private const BALER_BARANGAY = '0307701001';
    private const OTHER_CITY_BARANGAY = '0307702001';

    protected function setUp(): void
    {
        parent::setUp();
        // 2027-03-01 08:00 in the Philippines.
        Carbon::setTestNow(Carbon::parse('2027-03-01 00:00:00', 'UTC'));
    }

    private function employer(): User
    {
        return User::factory()->create(['account_type' => 'personal', 'setup_completed_at' => now(),
            'setup_answers' => ['mode' => 'employer', 'owns_business' => 'yes', 'business_region' => self::REGION,
                'business_area' => self::AURORA, 'business_city' => self::BALER, 'business_barangay' => self::BALER_BARANGAY,
                'business_street' => 'Registered street'],
            'employer_verification_status' => 'verified']);
    }

    private function task(string $industry, string $name): int
    {
        return Task::whereBelongsTo(Industry::where('code', $industry)->sole())->where('name', $name)->value('id');
    }

    private function payload(array $overrides = []): array
    {
        return array_replace([
            'title' => 'Repair the bathroom sink',
            'industry_id' => Industry::where('code', 'repair')->value('id'),
            'tasks' => [$this->task('repair', 'Plumbing')],
            'description' => 'Replace the sink trap.',
            'skills' => ['Pipe fitting'],
            'experience_level' => 'some',
            'work_setup' => 'onsite',
            'region_code' => self::REGION, 'area_code' => self::AURORA, 'city_code' => self::BALER,
            'barangay_code' => self::BALER_BARANGAY, 'street' => '12 Rizal St., near the chapel',
            'start_date' => '2027-03-05', 'start_time' => '09:30',
            'duration_value' => '4', 'duration_unit' => 'hours',
            'workers_needed' => '2', 'pay_type' => 'hourly', 'price' => '150.50',
            'materials' => 'employer', 'provides_meals' => '1', 'provides_transport' => '0',
        ], $overrides);
    }

    public function test_the_phone_menu_opens_the_job_post_group_only_on_its_pages(): void
    {
        $this->actingAs($this->employer());
        $group = '/<details class="nav-menu-group" name="nav-menu-groups"\s+open\s*>/';
        $home = $this->get(route('employer.dashboard'))->assertOk()->assertSee('class="nav-menu-group"', false);
        $this->assertDoesNotMatchRegularExpression($group, $home->getContent());
        $drafts = $this->get(route('employer.requests.drafts'))->assertOk()
            ->assertSee('aria-controls="dashboard-menu"', false)
            ->assertSeeInOrder(['class="nav-menu-group"', 'Job post', route('employer.requests.create'), 'Post a job',
                route('employer.requests.index'), 'Posted jobs',
                route('employer.requests.drafts'), 'aria-current="page"', 'Drafts'], false);
        $this->assertMatchesRegularExpression($group, $drafts->getContent());
    }

    public function test_publish_edit_and_owner_only_pages(): void
    {
        $disk = Storage::fake('local');
        $owner = $this->employer();
        $this->actingAs($owner)->get(route('employer.requests.create'))->assertOk()
            ->assertSee('Registered street')->assertSee('Choose tasks that one worker will do.')
            ->assertSee('Check the plumbing problem, repair or replace the affected part, and test it for leaks.')
            ->assertSee('EKSPERTO recommended price: not yet available')
            ->assertSee('value="'.self::BALER_BARANGAY.'" selected', false);
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+j6V0AAAAASUVORK5CYII=');
        $index = route('employer.requests.index');
        $this->post($index, $this->payload(['image' => UploadedFile::fake()->createWithContent('sink.png', $png),
            'user_id' => 999, 'status' => 'closed']))->assertSessionHasNoErrors()->assertRedirect($index);

        $post = ServiceRequest::sole();
        $this->assertSame($owner->id, $post->user_id);
        $this->assertSame(RequestStatus::Open, $post->status);
        $this->assertSame('2027-03-05 09:30:00', $post->getRawOriginal('scheduled_at'));
        $this->assertSame(['Plumbing'], $post->jobTasks->pluck('name')->all());
        $this->assertSame(['Pipe fitting'], $post->skills->pluck('name')->all());
        $this->assertSame([2, '150.50', true, false], [$post->workers_needed, $post->price, $post->provides_meals, $post->provides_transport]);
        $this->assertNull($post->industry);
        $this->assertNull($post->location);

        $this->get($index)->assertOk()->assertSee('Repair the bathroom sink')->assertSee('“Repair the bathroom sink” is published.')
            ->assertSee(route('employer.requests.copy', $post))->assertSee('src="'.route('employer.requests.image', $post).'"', false)
            ->assertDontSee(Industries::cover('repair'))->assertSee('Barangay I, Baler, Aurora')
            ->assertDontSee('12 Rizal St.')->assertSee('₱150.50 per hour')->assertSee('4 hours')->assertSee('2 workers')->assertSee('Open');
        $this->get(route('employer.requests.edit', $post))->assertOk()->assertSee('Replace the sink trap.')->assertSee('Pipe fitting')
            ->assertSee('data-current="'.route('employer.requests.image', $post).'"', false)->assertSee('Replace photo')->assertSee('name="remove_image"', false);
        $this->get(route('employer.requests.applicants', $post))->assertOk()->assertSee('No applicants yet.');
        $this->get(route('employer.requests.image', $post))->assertOk();

        $this->actingAs($this->employer())->get($index)->assertDontSee('Repair the bathroom sink');
        foreach (['edit', 'copy', 'applicants', 'image'] as $page) {
            $this->get(route('employer.requests.'.$page, $post))->assertNotFound();
        }
        $this->patch(route('employer.requests.update', $post), $this->payload())->assertNotFound();
        $this->patch(route('employer.requests.close', $post))->assertNotFound();
        $this->assertSame(RequestStatus::Open, $post->fresh()->status);

        $this->actingAs($owner)->patch(route('employer.requests.update', $post), $this->payload([
            'remove_image' => '1', 'street' => 'Revised street', 'skills' => [], 'description' => '',
        ]))->assertSessionHasNoErrors()->assertRedirect($index);
        $post->refresh();
        $disk->assertMissing('service-requests/'.$owner->id.'/sink.png');
        $this->assertNull($post->image_path);
        $this->assertSame('Revised street', $post->street);
        $this->assertNull($post->description);
        $this->assertCount(0, $post->skills);
    }

    public function test_an_onsite_job_can_have_a_map_pin_in_the_philippines(): void
    {
        $this->actingAs($this->employer())->get(route('employer.requests.create'))->assertOk()->assertSee('Use my current location');
        $store = route('employer.requests.store');
        foreach ([['latitude' => '15.758812'], ['latitude' => '40.7', 'longitude' => '-74.0'], ['latitude' => 'north', 'longitude' => 'east']] as $pin) {
            $this->post($store, $this->payload($pin))->assertSessionHasErrors();
            $this->post($store, $this->payload($pin + ['action' => 'draft']))->assertSessionHasErrors();
        }
        $this->assertSame(0, ServiceRequest::count());

        $pin = ['latitude' => '15.758812', 'longitude' => '121.562234'];
        $this->post($store, $this->payload($pin))->assertSessionHasNoErrors();
        $post = ServiceRequest::sole();
        $this->assertEqualsWithDelta(15.758812, $post->latitude, 0.0000001);
        $this->assertEqualsWithDelta(121.562234, $post->longitude, 0.0000001);
        foreach (['edit', 'copy'] as $page) {
            $this->get(route('employer.requests.'.$page, $post))->assertOk()->assertSee('15.758812')->assertSee('121.562234');
        }

        $this->patch(route('employer.requests.update', $post), $this->payload(['latitude' => '', 'longitude' => '']))->assertSessionHasNoErrors();
        $this->assertNull($post->refresh()->latitude);

        $online = Task::where('can_be_online', true)->where('name', '!=', Task::OTHERS)->firstOrFail();
        $this->patch(route('employer.requests.update', $post), $this->payload($pin + ['work_setup' => 'online',
            'industry_id' => $online->industry_id, 'tasks' => [$online->id]]))->assertSessionHasNoErrors();
        $this->assertSame(WorkSetup::Online, $post->refresh()->work_setup);
        $this->assertNull($post->latitude);
        $this->assertNull($post->longitude);
    }

    public function test_the_job_form_can_load_the_boundary_of_a_barangay(): void
    {
        $url = fn (string $barangay) => route('employer.requests.barangay-boundary', compact('barangay'));
        $this->getJson($url(self::BALER_BARANGAY))->assertUnauthorized();
        $boundary = $this->actingAs($this->employer())->getJson($url(self::BALER_BARANGAY))->assertOk()->json('boundary');
        $outline = $boundary[0][0];
        $this->assertGreaterThan(3, count($outline));
        $this->assertSame($outline[0], end($outline));
        foreach ($outline as [$latitude, $longitude]) {
            $this->assertEqualsWithDelta(15.76, $latitude, 0.01);
            $this->assertEqualsWithDelta(121.56, $longitude, 0.01);
        }
        $this->getJson($url('9999999999'))->assertOk()->assertExactJson(['boundary' => null]);
        $this->getJson($url('../../index'))->assertUnprocessable();
        $this->actingAs(User::factory()->create(['setup_completed_at' => now(), 'setup_answers' => ['mode' => 'job_seeker']]))
            ->getJson($url(self::BALER_BARANGAY))->assertForbidden();
    }

    public function test_the_street_is_optional_only_with_a_map_pin(): void
    {
        $store = route('employer.requests.store');
        $this->actingAs($this->employer())->post($store, $this->payload(['street' => '']))->assertSessionHasErrors('street');
        $this->post($store, $this->payload(['street' => '', 'latitude' => '', 'longitude' => '']))->assertSessionHasErrors('street');
        $this->assertSame(0, ServiceRequest::count());

        $pin = ['latitude' => '15.7602', 'longitude' => '121.561'];
        $this->post($store, $this->payload($pin + ['street' => '']))->assertSessionHasNoErrors();
        $post = ServiceRequest::sole();
        $this->assertNull($post->street);
        $this->get(route('employer.requests.edit', $post))->assertOk();
        $this->patch(route('employer.requests.update', $post), $this->payload(['street' => '', 'latitude' => '', 'longitude' => '']))
            ->assertSessionHasErrors('street');
    }

    public function test_the_job_form_can_find_the_address_of_a_map_pin(): void
    {
        $url = route('employer.requests.pin-address');
        $baler = ['latitude' => '15.7602', 'longitude' => '121.561'];
        $this->postJson($url, $baler)->assertUnauthorized();
        $this->actingAs($this->employer())->postJson($url, $baler)->assertOk()
            ->assertJsonPath('codes', ['region' => self::REGION, 'area' => self::AURORA, 'city' => self::BALER, 'barangay' => self::BALER_BARANGAY])
            ->assertJsonPath('choices.city.'.self::BALER, 'Baler')
            ->assertJsonPath('address', fn (string $address) => str_contains($address, 'Baler, Aurora'));

        // Manila is an independent city, so it has no separate city code.
        $manila = $this->postJson($url, ['latitude' => '14.5826', 'longitude' => '120.9787'])->assertOk()->json();
        $this->assertStringContainsString('Manila', $manila['address']);
        $this->assertArrayHasKey($manila['codes']['barangay'], $manila['choices']['barangay']);

        $this->postJson($url, ['latitude' => '12', 'longitude' => '115'])->assertOk()->assertExactJson(['codes' => null]);
        $this->postJson($url, ['latitude' => '40.7', 'longitude' => '-74'])->assertUnprocessable();
        $this->actingAs(User::factory()->create(['setup_completed_at' => now(), 'setup_answers' => ['mode' => 'job_seeker']]))
            ->postJson($url, $baler)->assertForbidden();
    }

    public function test_start_must_be_in_the_future_in_philippine_time_and_within_a_year(): void
    {
        $this->actingAs($this->employer());
        // 07:30 PHT is already past at 08:00 PHT even though it is later than the current UTC time.
        $this->post(route('employer.requests.store'), $this->payload(['start_date' => '2027-03-01', 'start_time' => '07:30']))
            ->assertSessionHasErrors(['start_date' => 'Choose a start date and time later than now (Philippine time).']);
        $this->post(route('employer.requests.store'), $this->payload(['start_date' => '2028-03-02']))
            ->assertSessionHasErrors(['start_date' => 'Choose a start date within 1 year.']);
        $this->post(route('employer.requests.store'), $this->payload(['start_date' => '2027-02-30', 'start_time' => '25:00']))
            ->assertSessionHasErrors(['start_date', 'start_time']);
        $this->assertDatabaseCount('service_requests', 0);
        $this->post(route('employer.requests.store'), $this->payload(['start_date' => '2027-03-01', 'start_time' => '08:30']))
            ->assertSessionHasNoErrors();
        $this->assertDatabaseCount('service_requests', 1);
    }

    public function test_address_codes_must_belong_to_their_parent(): void
    {
        $this->actingAs($this->employer());
        $this->post(route('employer.requests.store'), $this->payload(['barangay_code' => self::OTHER_CITY_BARANGAY]))
            ->assertSessionHasErrors(['barangay_code']);
        $this->post(route('employer.requests.store'), $this->payload(['area_code' => '1381300000']))
            ->assertSessionHasErrors(['area_code']);
        $this->post(route('employer.requests.store'), $this->payload([
            'region_code' => '1300000000', 'area_code' => '1381300000', 'city_code' => self::BALER, 'barangay_code' => '1381300001',
        ]))->assertSessionHasErrors(['city_code' => 'An independent city has no separate city or municipality.']);
        $this->post(route('employer.requests.store'), $this->payload(['street' => '', 'region_code' => '']))
            ->assertSessionHasErrors(['street', 'region_code']);
        $this->assertDatabaseCount('service_requests', 0);

        $this->post(route('employer.requests.store'), $this->payload([
            'region_code' => '1300000000', 'area_code' => '1381300000', 'city_code' => null, 'barangay_code' => '1381300001',
        ]))->assertSessionHasNoErrors();
        $this->assertSame(['1381300000', null], [ServiceRequest::sole()->area_code, ServiceRequest::sole()->city_code]);
    }

    public function test_online_work_needs_every_task_to_allow_it(): void
    {
        $this->actingAs($this->employer());
        $this->post(route('employer.requests.store'), $this->payload([
            'tasks' => [$this->task('repair', 'Plumbing'), $this->task('repair', 'Others')], 'other_task' => 'Check the water meter',
            'work_setup' => 'online',
        ]))->assertSessionHasErrors(['work_setup' => 'Online work is available only when every chosen task can be done online.']);
        $this->assertDatabaseCount('service_requests', 0);

        $this->post(route('employer.requests.store'), $this->payload([
            'industry_id' => Industry::where('code', 'technology')->value('id'), 'tasks' => [$this->task('technology', 'Website Updates')],
            'work_setup' => 'online', 'region_code' => null, 'area_code' => null, 'city_code' => null, 'barangay_code' => null, 'street' => null,
        ]))->assertSessionHasNoErrors();
        $post = ServiceRequest::sole();
        $this->assertSame(WorkSetup::Online, $post->work_setup);
        $this->assertSame([null, null, null, null, null], [$post->region_code, $post->area_code, $post->city_code, $post->barangay_code, $post->street]);
        $this->get(route('employer.requests.index'))->assertSee('Online');

        // Online with codes still sent: the address is dropped.
        $this->post(route('employer.requests.store'), $this->payload([
            'industry_id' => Industry::where('code', 'technology')->value('id'), 'tasks' => [$this->task('technology', 'Website Updates')],
            'work_setup' => 'online',
        ]))->assertSessionHasNoErrors();
        $this->assertNull(ServiceRequest::latest('id')->first()->region_code);

        // An on-site-only task with no work setup sent is saved as on-site.
        $this->post(route('employer.requests.store'), $this->payload(['work_setup' => null]))->assertSessionHasNoErrors();
        $this->assertSame(WorkSetup::Onsite, ServiceRequest::latest('id')->first()->work_setup);
    }

    public function test_job_task_description_skill_and_pay_rules(): void
    {
        $this->actingAs($this->employer());
        $url = route('employer.requests.store');
        $this->post($url, $this->payload([
            'title' => 'Fix', 'tasks' => [$this->task('household', 'House Cleaning')], 'description' => str_repeat('a', 1001),
            'skills' => ['A', str_repeat('b', 51)], 'experience_level' => 'expert', 'workers_needed' => '21', 'price' => '0',
            'materials' => 'anyone', 'image' => [UploadedFile::fake()->create('one.pdf')],
        ]))->assertSessionHasErrors(['title', 'tasks.0', 'description', 'skills.0', 'skills.1', 'experience_level',
            'workers_needed', 'price', 'materials', 'image']);
        $this->post($url, $this->payload(['title' => str_repeat('t', 101), 'tasks' => [], 'price' => '10000000']))
            ->assertSessionHasErrors(['title', 'tasks', 'price']);
        $this->post($url, $this->payload(['tasks' => [$this->task('repair', 'Others')], 'other_task' => '']))
            ->assertSessionHasErrors(['other_task']);
        $this->post($url, $this->payload(['skills' => array_map(fn ($i) => "Skill $i", range(1, 9))]))
            ->assertSessionHasErrors(['skills']);
        $this->post($url, $this->payload(['skills' => ['Welding', 'welding']]))->assertSessionHasErrors(['skills.1']);
        $this->post($url, $this->payload(['duration_value' => '25', 'duration_unit' => 'hours']))->assertSessionHasErrors(['duration_value']);
        $this->post($url, $this->payload(['duration_value' => '31', 'duration_unit' => 'days', 'pay_type' => 'daily']))->assertSessionHasErrors(['duration_value']);
        $this->post($url, $this->payload(['pay_type' => 'hourly', 'duration_unit' => 'days', 'duration_value' => '2']))
            ->assertSessionHasErrors(['duration_unit' => 'Hourly pay needs a duration in hours.']);
        $this->post($url, $this->payload(['pay_type' => 'daily', 'duration_unit' => 'hours']))
            ->assertSessionHasErrors(['duration_unit' => 'Daily pay needs a duration in days.']);
        $this->assertDatabaseCount('service_requests', 0);

        $existing = Skill::create(['name' => 'Pipe Fitting']);
        $this->post($url, $this->payload([
            'description' => '', 'skills' => ['  pipe   fitting ', 'Soldering'],
            'tasks' => [$this->task('repair', 'Plumbing'), $this->task('repair', 'Others')], 'other_task' => 'Check the water meter',
            'pay_type' => 'fixed', 'duration_value' => '30', 'duration_unit' => 'days',
        ]))->assertSessionHasNoErrors();
        $post = ServiceRequest::sole();
        $this->assertNull($post->description);
        $this->assertSame('Check the water meter', $post->other_task);
        $this->assertEqualsCanonicalizing([$existing->id, Skill::where('name', 'Soldering')->value('id')], $post->skills->pluck('id')->all());
        $this->assertSame(2, Skill::count());
        $this->get(route('employer.requests.index'))->assertSee('Others: Check the water meter')->assertSee('₱150.50 per worker')->assertSee('30 days');
    }

    public function test_close_is_owner_only_and_a_closed_job_cannot_be_edited(): void
    {
        $owner = $this->employer();
        $this->actingAs($owner)->post(route('employer.requests.store'), $this->payload())->assertSessionHasNoErrors();
        $post = ServiceRequest::sole();
        $this->get(route('employer.requests.index'))->assertSee('Close this job?')->assertSee(route('employer.requests.close', $post))
            ->assertSee('Actions for '.$post->title)->assertSee(route('employer.requests.applicants', $post))->assertDontSee('class="job-poster"', false);

        $this->patch(route('employer.requests.close', $post))->assertRedirect(route('employer.requests.index'));
        $this->assertSame(RequestStatus::Closed, $post->fresh()->status);
        $this->get(route('employer.requests.index'))->assertSee('Closed')
            ->assertDontSee(route('employer.requests.edit', $post))->assertDontSee(route('employer.requests.close', $post));
        $this->get(route('employer.requests.edit', $post))->assertRedirect(route('employer.requests.index'));
        $this->patch(route('employer.requests.update', $post), $this->payload(['title' => 'Changed after closing']))->assertForbidden();
        $this->assertSame('Repair the bathroom sink', $post->fresh()->title);
    }

    public function test_post_another_job_copies_only_place_and_schedule_and_saves_nothing(): void
    {
        $owner = $this->employer();
        $this->actingAs($owner)->post(route('employer.requests.store'), $this->payload([
            'street' => 'Copied street', 'provides_meals' => '1', 'provides_transport' => '1', 'description' => 'Not copied text',
            'skills' => ['Not copied skill'],
        ]))->assertSessionHasNoErrors();
        $post = ServiceRequest::sole();

        $this->get(route('employer.requests.copy', $post))->assertOk()
            ->assertSee('value="Copied street"', false)->assertSee('value="2027-03-05"', false)->assertSee('value="09:30"', false)
            ->assertSee('value="4"', false)->assertSee('value="'.self::BALER_BARANGAY.'" selected', false)
            ->assertDontSee('Repair the bathroom sink')->assertDontSee('Not copied text')->assertDontSee('Not copied skill')
            ->assertDontSee('value="150.50"', false)->assertSee(route('employer.requests.store'));
        $this->assertDatabaseCount('service_requests', 1);

        DB::table('service_requests')->where('id', $post->id)->update(['scheduled_at' => '2027-03-01 07:00:00']);
        $this->get(route('employer.requests.copy', $post))->assertOk()->assertDontSee('value="2027-03-01"', false)
            ->assertSee('value="Copied street"', false);
        $this->assertDatabaseCount('service_requests', 1);
    }

    public function test_an_expired_job_is_hidden_until_its_employer_sets_a_new_date(): void
    {
        $owner = $this->employer();
        $seeker = User::factory()->create(['setup_completed_at' => now(), 'setup_answers' => ['mode' => 'job_seeker']]);
        $list = route('jobseeker.jobs.index', ['industry' => 'all']);
        $this->actingAs($owner)->post(route('employer.requests.store'), $this->payload())->assertSessionHasNoErrors();
        $post = ServiceRequest::sole();
        $page = route('employers.jobs.show', [$owner, $post]);
        $this->actingAs($seeker)->get($list)->assertSee($post->title);
        $this->get($page)->assertOk();

        // The job starts on 2027-03-05 09:30 in the Philippines.
        Carbon::setTestNow(Carbon::parse('2027-03-05 01:30:00', 'UTC'));
        $this->get($list)->assertOk()->assertDontSee($post->title);
        $this->get(route('employers.show', $owner))->assertOk()->assertDontSee($post->title);
        $this->get($page)->assertNotFound();
        $this->actingAs(User::factory()->create(['is_admin' => true]))->get($page)->assertOk()->assertSee('Expired');

        $update = route('employer.requests.update', $post);
        $this->actingAs($owner)->get(route('employer.requests.index'))->assertOk()->assertSee('Expired')
            ->assertSee('Are you still looking for')->assertSee('href="'.route('employer.requests.edit', $post).'#request-date">Set new date', false);
        $this->get(route('employer.profile'))->assertOk()->assertSee('Expired')->assertSee('Set new date');
        $this->get(route('employer.requests.edit', $post))->assertOk()->assertSee('This job expired on Mar 5, 2027')
            ->assertDontSee('value="2027-03-05"', false);
        $this->patch($update, $this->payload())->assertSessionHasErrors('start_date');
        $this->patch($update, $this->payload(['start_date' => '2027-03-12']))->assertSessionHasNoErrors();

        $this->assertDatabaseCount('service_requests', 1);
        $this->get(route('employer.requests.index'))->assertOk()->assertDontSee('Expired');
        $this->actingAs($seeker)->get($list)->assertSee($post->title);
        $this->get($page)->assertOk()->assertSee('Mar 12, 2027');
    }

    public function test_the_employer_is_notified_once_for_each_expiry(): void
    {
        $owner = $this->employer();
        $index = route('employer.requests.index');
        $this->actingAs($owner)->post($index, $this->payload())->assertSessionHasNoErrors();
        $post = ServiceRequest::sole();
        $this->get($index)->assertOk()->assertSee('No notifications yet.');

        Carbon::setTestNow(Carbon::parse('2027-03-05 02:30:00', 'UTC'));
        $this->get($index)->assertOk()->assertSee('Notifications, 1 unread')->assertSee('has expired. Set a new date')->assertSee('1 hour ago');
        $this->get($index)->assertOk();
        $this->assertDatabaseCount('notifications', 1);

        $open = route('employer.notifications.open', $owner->notifications()->sole()->id);
        $this->actingAs($this->employer())->post($open)->assertNotFound();
        $this->actingAs(User::factory()->create(['setup_completed_at' => now(), 'setup_answers' => ['mode' => 'job_seeker']]))
            ->post($open)->assertForbidden();
        $this->assertNull($owner->notifications()->sole()->read_at);
        $page = route('employers.jobs.show', [$owner, $post]);
        $this->actingAs($owner)->post($open)->assertRedirect($page);
        $this->get($page)->assertOk()->assertSee('Set new date')->assertDontSee('1 unread');

        $this->patch(route('employer.requests.update', $post), $this->payload(['start_date' => '2027-03-12']))->assertSessionHasNoErrors();
        Carbon::setTestNow(Carbon::parse('2027-03-13 00:00:00', 'UTC'));
        $this->get($index)->assertOk()->assertSee('Notifications, 1 unread');
        $this->assertDatabaseCount('notifications', 2);
    }

    public function test_drafts_save_incomplete_posts_and_publish_with_full_checks(): void
    {
        $disk = Storage::fake('local');
        $owner = $this->employer();
        $index = route('employer.requests.index');
        $drafts = route('employer.requests.drafts');
        $this->actingAs($owner)->get(route('employer.requests.create'))->assertOk()
            ->assertSee('Job post')->assertSee('Posted jobs')->assertSee('Save as draft')->assertSee('Publish');

        $this->post($index, ['action' => 'draft', 'title' => ''])->assertSessionHasErrors('title');
        $this->post($index, ['action' => 'draft', 'title' => 'Half-done sink job', 'price' => '-5'])->assertSessionHasErrors('price');
        $this->post($index, ['action' => 'draft', 'title' => 'Half-done sink job', 'start_date' => '2027-03-05'])
            ->assertSessionHasErrors('start_time');
        $this->assertDatabaseCount('service_requests', 0);

        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+j6V0AAAAASUVORK5CYII=');
        $this->post($index, ['action' => 'draft', 'title' => 'Half-done sink job', 'user_id' => 999, 'status' => 'open',
            'image' => UploadedFile::fake()->createWithContent('sink.png', $png)])
            ->assertSessionHasNoErrors()->assertRedirect($drafts);
        $draft = ServiceRequest::sole();
        $this->assertSame([RequestStatus::Draft, $owner->id, null, null, null], [$draft->status, $draft->user_id, $draft->scheduled_at, $draft->price, $draft->industry_id]);

        $this->get($index)->assertOk()->assertDontSee('Half-done sink job');
        $this->get($drafts)->assertOk()->assertSee('Half-done sink job')->assertSee('No industry yet')
            ->assertSee(route('employer.requests.edit', $draft))->assertSee(route('employer.requests.image', $draft));
        $this->get(route('employer.requests.edit', $draft))->assertOk()->assertSee('Edit draft')->assertSee('Save as draft');
        $this->patch(route('employer.requests.close', $draft))->assertNotFound();
        $this->get(route('employer.requests.applicants', $draft))->assertNotFound();

        $this->patch(route('employer.requests.update', $draft), ['title' => 'Half-done sink job'])
            ->assertSessionHasErrors(['industry_id', 'tasks', 'start_date', 'price']);
        $this->assertSame(RequestStatus::Draft, $draft->fresh()->status);

        $this->patch(route('employer.requests.update', $draft), $this->payload(['action' => 'draft']))->assertRedirect($drafts);
        $this->assertNull($draft->fresh()->published_at);
        $publishedAt = now()->addHour()->startOfSecond();
        Carbon::setTestNow($publishedAt);
        $this->patch(route('employer.requests.update', $draft), $this->payload())
            ->assertSessionHasNoErrors()->assertRedirect($index)->assertSessionHas('published_id', $draft->id);
        $draft->refresh();
        $this->assertSame(RequestStatus::Open, $draft->status);
        $this->assertTrue($publishedAt->equalTo($draft->published_at));
        $this->assertNotNull($draft->image_path);
        $this->get($index)->assertSee('“Repair the bathroom sink” is published.');
        $this->get($drafts)->assertDontSee('Repair the bathroom sink');

        Carbon::setTestNow($publishedAt->copy()->addHour());
        $this->patch(route('employer.requests.update', $draft), $this->payload())->assertSessionHasNoErrors();
        $this->assertTrue($publishedAt->equalTo($draft->fresh()->published_at));

        $this->get(route('employer.requests.edit', $draft))->assertOk()->assertSee('Edit job')->assertDontSee('Save as draft');
        $this->patch(route('employer.requests.update', $draft), $this->payload(['action' => 'draft']))->assertForbidden();
        $this->assertSame(RequestStatus::Open, $draft->fresh()->status);
        $this->delete(route('employer.requests.destroy', $draft))->assertNotFound();

        $this->post($index, ['action' => 'draft', 'title' => 'Draft to delete',
            'image' => UploadedFile::fake()->createWithContent('old.png', $png)])->assertRedirect($drafts);
        $toDelete = ServiceRequest::where('title', 'Draft to delete')->sole();
        $this->actingAs($this->employer())->delete(route('employer.requests.destroy', $toDelete))->assertNotFound();
        $this->actingAs($owner)->delete(route('employer.requests.destroy', $toDelete))->assertRedirect($drafts);
        $this->assertModelMissing($toDelete);
        $disk->assertMissing($toDelete->image_path);
    }

    public function test_auto_save_updates_one_draft_and_never_a_published_post(): void
    {
        Storage::fake('local');
        $owner = $this->employer();
        $store = route('employer.requests.store');
        $this->postJson($store, ['action' => 'draft', 'title' => 'Auto saved job'])->assertUnauthorized();
        $this->actingAs($owner)->postJson($store, ['action' => 'draft', 'title' => 'Abc'])->assertJsonValidationErrors('title');
        $this->assertDatabaseCount('service_requests', 0);

        $response = $this->postJson($store, ['action' => 'draft', 'title' => 'Auto saved job'])->assertOk();
        $draft = ServiceRequest::sole();
        $update = route('employer.requests.update', $draft);
        $response->assertExactJson(['update_url' => $update, 'edit_url' => route('employer.requests.edit', $draft), 'image_url' => null]);
        $this->get(route('employer.requests.edit', $draft))->assertOk()->assertSee('request-save-status');

        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+j6V0AAAAASUVORK5CYII=');
        $this->patch($update, ['action' => 'draft', 'title' => 'Auto saved again', 'image' => UploadedFile::fake()->createWithContent('sink.png', $png)],
            ['Accept' => 'application/json'])->assertOk()->assertJsonPath('image_url', route('employer.requests.image', $draft));
        $this->assertSame(['Auto saved again', RequestStatus::Draft], [ServiceRequest::sole()->title, $draft->fresh()->status]);

        $this->actingAs($this->employer())->patchJson($update, ['action' => 'draft', 'title' => 'Not my draft'])->assertNotFound();
        $this->actingAs($owner)->patch($update, $this->payload())->assertSessionHasNoErrors();
        $this->patchJson($update, ['action' => 'draft', 'title' => 'Late auto save'])->assertForbidden();
        $this->assertSame('Repair the bathroom sink', ServiceRequest::sole()->title);
        $this->get(route('employer.requests.edit', $draft))->assertOk()->assertDontSee('request-save-status');
    }

    public function test_posts_without_a_photo_use_their_industry_cover(): void
    {
        foreach (Industry::pluck('code') as $code) {
            $this->assertFileExists(public_path("images/industries/$code.svg"));
            $this->assertStringEndsWith("/images/industries/$code.svg", Industries::cover($code));
        }
        $this->assertStringEndsWith('/images/industries/other.svg', Industries::cover('unknown'));
        $this->assertStringEndsWith('/images/industries/other.svg', Industries::cover(null));

        $owner = $this->employer();
        $this->actingAs($owner)->get(route('employer.requests.create'))->assertOk()->assertDontSee('/images/industries/')
            ->assertSee('Choose photo')->assertDontSee('data-current=', false);
        $this->post(route('employer.requests.index'), $this->payload())->assertSessionHasNoErrors();
        $post = ServiceRequest::sole();
        $this->assertSame(Industries::cover('repair'), $post->coverImageUrl());
        $this->get(route('employer.requests.index'))->assertOk()->assertSee('src="'.Industries::cover('repair').'"', false);

        $post->image_path = 'service-requests/'.$owner->id.'/photo.png';
        $this->assertSame(route('employer.requests.image', $post), $post->coverImageUrl());

        $legacy = new ServiceRequest(['industry' => 'pets']);
        $this->assertSame(Industries::cover('pets'), $legacy->coverImageUrl());
    }

    public function test_old_posts_still_display_with_their_location_text(): void
    {
        $owner = $this->employer();
        $id = DB::table('service_requests')->insertGetId([
            'user_id' => $owner->id, 'industry' => 'retail', 'tasks' => json_encode(['Shelf Restocking']),
            'location' => 'Old typed address, Cagayan', 'scheduled_at' => '2026-12-17 15:46:00', 'price' => 500,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        (require database_path('migrations/2026_12_27_000003_link_existing_service_requests_to_catalog.php'))->up();
        $this->actingAs($owner)->get(route('employer.requests.index'))->assertOk()
            ->assertSee('Shelf Restocking')->assertSee('Old typed address, Cagayan')->assertSee('₱500.00 per worker')->assertSee('Closed');
        $this->get(route('employer.requests.copy', $id))->assertOk()->assertSee('value="'.self::BALER_BARANGAY.'" selected', false);
    }

    public function test_old_posts_closed_by_the_migration_can_get_a_new_date(): void
    {
        $owner = $this->employer();
        $old = ['user_id' => $owner->id, 'industry' => 'retail', 'tasks' => json_encode(['Shelf Restocking']), 'status' => 'closed',
            'location' => 'Old typed address', 'scheduled_at' => '2026-12-17 15:46:00', 'price' => 500, 'created_at' => '2026-12-16 07:47:27'];
        $id = DB::table('service_requests')->insertGetId($old + ['updated_at' => '2026-12-16 07:47:27']);
        $closedByHand = DB::table('service_requests')->insertGetId($old + ['updated_at' => '2026-12-18 08:00:00']);
        (require database_path('migrations/2026_12_27_000003_link_existing_service_requests_to_catalog.php'))->up();
        DB::table('service_requests')->where('id', $closedByHand)->update(['updated_at' => '2026-12-28 08:00:00']);
        (require database_path('migrations/2026_12_30_000002_reopen_posts_closed_by_the_catalog_migration.php'))->up();
        $this->assertSame(RequestStatus::Closed, ServiceRequest::find($closedByHand)->status);

        $this->actingAs($owner)->get(route('employer.requests.index'))->assertOk()->assertSee('Expired')
            ->assertSee(route('employer.requests.edit', $id))->assertDontSee(route('employer.requests.edit', $closedByHand));
        $this->get(route('employer.requests.edit', $id))->assertOk()->assertSee('This job expired on Dec 17, 2026')
            ->assertSee('value="'.self::BALER_BARANGAY.'" selected', false);
        $this->patch(route('employer.requests.update', $id), $this->payload())->assertSessionHasNoErrors();
        $post = ServiceRequest::find($id);
        $this->assertFalse($post->isExpired());
        $this->assertSame('2027-03-05 09:30:00', $post->getRawOriginal('scheduled_at'));
    }

    public function test_new_posts_default_to_the_account_industry_but_allow_another(): void
    {
        $retail = Industry::where('code', 'retail')->value('id');
        $repair = Industry::where('code', 'repair')->value('id');
        $selected = fn ($response, int $id) => preg_match('/<option value="'.$id.'"[^>]*\sselected/', $response->getContent()) === 1;
        $hint = 'You can choose a different industry for this job.';
        $create = route('employer.requests.create');
        $owner = $this->employer();

        $this->actingAs($owner)->get($create)->assertOk()->assertDontSee($hint);
        $owner->forceFill(['setup_answers' => ['industry' => 'finance'] + $owner->setup_answers])->save();
        $this->get($create)->assertOk()->assertDontSee($hint);

        $owner->forceFill(['setup_answers' => ['industry' => 'retail'] + $owner->setup_answers])->save();
        $page = $this->get($create)->assertOk()->assertSee($hint);
        $this->assertTrue($selected($page, $retail));

        $this->post(route('employer.requests.store'), $this->payload())->assertSessionHasNoErrors();
        $post = ServiceRequest::sole();
        $this->assertSame($repair, $post->industry_id);
        $this->assertSame(['Plumbing'], $post->jobTasks->pluck('name')->all());
        $this->assertSame('retail', $owner->fresh()->setup_answers['industry']);

        $edit = $this->get(route('employer.requests.edit', $post))->assertOk()->assertDontSee($hint);
        $this->assertTrue($selected($edit, $repair));
        $this->assertFalse($selected($edit, $retail));
        $this->assertTrue($selected($this->get(route('employer.requests.copy', $post))->assertOk(), $retail));

        $this->from($create)->post(route('employer.requests.store'), $this->payload(['title' => '']))->assertSessionHasErrors('title');
        $this->assertTrue($selected($this->get($create), $repair));
    }

    public function test_only_employers_with_dashboard_access_can_publish(): void
    {
        $url = route('employer.requests.store');
        $this->post($url)->assertRedirect(route('login'));
        $seeker = $this->employer();
        $seeker->forceFill(['setup_answers' => ['mode' => 'job_seeker']])->save();
        $this->actingAs($seeker)->post($url)->assertForbidden();
        $this->get(route('employer.requests.address', ['region' => self::REGION]))->assertForbidden();
        foreach (['company', 'institution'] as $type) {
            $user = User::factory()->create(['account_type' => $type, 'setup_completed_at' => now(),
                $type.'_verification_status' => 'pending']);
            $this->actingAs($user)->post($url)->assertRedirect(route($type.'.pending'));
            $user->forceFill([$type.'_verification_status' => 'verified'])->save();
            $this->actingAs($user)->get(route('employer.requests.create'))->assertOk();
            $this->get(route('employer.requests.address', ['region' => self::REGION, 'area' => self::AURORA]))->assertOk()
                ->assertJsonPath('city.'.self::BALER, 'Baler');
        }
    }
}
