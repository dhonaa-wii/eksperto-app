<?php

namespace Tests\Feature;

use App\Models\Industry;
use App\Models\ServiceRequest;
use App\Models\Task;
use App\Models\User;
use App\Support\Industries;
use Database\Seeders\IndustryTaskSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\TestCase;

class JobCatalogMigrationTest extends TestCase
{
    use RefreshDatabase;

    private function linkExistingPosts(): void
    {
        (require database_path('migrations/2026_12_27_000003_link_existing_service_requests_to_catalog.php'))->up();
    }

    private function oldPost(User $user, string $industry, array $tasks, string $scheduledAt): int
    {
        return DB::table('service_requests')->insertGetId([
            'user_id' => $user->id, 'industry' => $industry, 'tasks' => json_encode($tasks),
            'location' => 'Old address text', 'scheduled_at' => $scheduledAt, 'price' => 500,
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    private function online(string $industry, string $task): bool
    {
        return Task::whereBelongsTo(Industry::where('code', $industry)->sole())->where('name', $task)->sole()->can_be_online;
    }

    public function test_catalog_is_seeded_from_industries_with_others_and_templates(): void
    {
        $taskCount = array_sum(array_map('count', Industries::TASKS)) + count(Industries::NAMES);
        $this->assertSame(count(Industries::NAMES), Industry::count());
        $this->assertSame($taskCount, Task::count());
        $this->assertSame(count(Industries::NAMES), Task::where('name', 'Others')->where('can_be_online', true)->count());
        $this->assertSame(0, Task::where('name', '!=', 'Others')->whereNull('description_template')->count());
        $this->assertSame(0, Industry::whereNull('description_template')->count());
        $this->assertNull(Task::where('name', 'Others')->value('description_template'));
        $this->assertSame('Check the plumbing problem, repair or replace the affected part, and test it for leaks.',
            Task::where('name', 'Plumbing')->value('description_template'));
        $this->assertTrue(Task::pluck('description_template')->filter()->every(fn ($text) => mb_strlen($text) <= 120));

        (new IndustryTaskSeeder)->run();
        $this->assertSame($taskCount, Task::count());
    }

    public function test_only_the_agreed_tasks_can_be_online(): void
    {
        foreach ([
            ['repair', 'Plumbing', false], ['repair', 'Others', true], ['technology', 'Website Updates', true],
            ['technology', 'Computer Setup', false], ['creative', 'Photography', false], ['creative', 'Video Editing', true],
            ['marketing', 'Sales Promotion', false], ['marketing', 'Content Scheduling', true],
            ['professional', 'Records Organization', false], ['professional', 'Data Entry', true],
            ['government', 'Records Organization', false], ['retail', 'Product Listing Upload', true],
            ['retail', 'Order Packing', false], ['tourism', 'Travel Itinerary Planning', true],
            ['tourism', 'Event Setup', false], ['education', 'Music Lessons', true], ['writing', 'Captioning', true],
            ['technical_services', 'CAD Drafting', true], ['household', 'House Cleaning', false],
        ] as [$industry, $task, $expected]) {
            $this->assertSame($expected, $this->online($industry, $task), "$industry: $task");
        }
    }

    public function test_existing_posts_are_linked_titled_and_closed_when_their_start_passed(): void
    {
        Carbon::setTestNow(Carbon::parse('2027-03-01 00:00:00', 'UTC'));
        $user = User::factory()->create();
        $longTasks = ['Car Washing and Interior Cleaning', 'Vehicle Detailing', 'Battery Testing and Replacement', 'Brake and Suspension Repair'];
        $future = $this->oldPost($user, 'automotive', $longTasks, '2027-03-01 09:00:00');
        // 07:00 Philippine time has already passed at 08:00 PHT (00:00 UTC), even though it is later than now in UTC.
        $past = $this->oldPost($user, 'retail', ['Shelf Restocking', 'Others'], '2027-03-01 07:00:00');

        $this->linkExistingPosts();

        $open = ServiceRequest::findOrFail($future);
        $this->assertSame('automotive', $open->industryRecord->code);
        $this->assertSame(mb_substr(implode(', ', $longTasks), 0, 100), $open->title);
        $this->assertSame(100, mb_strlen($open->title));
        $this->assertEqualsCanonicalizing($longTasks, $open->jobTasks->pluck('name')->all());
        $this->assertSame(['onsite', 'fixed', 1, 'open'], [$open->work_setup->value, $open->pay_type->value, $open->workers_needed, $open->status->value]);
        $this->assertNull($open->duration_value);
        $this->assertNull($open->experience_level);
        $this->assertNull($open->provides_meals);
        $this->assertNull($open->region_code);
        $this->assertSame('Old address text', $open->location);

        $closed = ServiceRequest::findOrFail($past);
        $this->assertSame('closed', $closed->status->value);
        $this->assertEqualsCanonicalizing(['Shelf Restocking', 'Others'], $closed->jobTasks->pluck('name')->all());

        $this->linkExistingPosts();
        $this->assertSame(6, DB::table('service_request_task')->count());
    }

    public function test_an_unmatched_task_stops_the_migration_without_partial_changes(): void
    {
        $user = User::factory()->create();
        $good = $this->oldPost($user, 'repair', ['Plumbing'], '2030-01-01 09:00:00');
        $this->oldPost($user, 'repair', ['Roof Welding'], '2030-01-01 09:00:00');

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('"Roof Welding" with no match');
        try {
            $this->linkExistingPosts();
        } finally {
            $this->assertNull(DB::table('service_requests')->where('id', $good)->value('industry_id'));
            $this->assertSame(0, DB::table('service_request_task')->count());
        }
    }
}
