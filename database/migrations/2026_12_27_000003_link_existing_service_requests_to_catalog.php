<?php

use Database\Seeders\IndustryTaskSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        (new IndustryTaskSeeder)->run();

        DB::transaction(function () {
            $industries = DB::table('industries')->pluck('id', 'code');
            // scheduled_at holds Philippine wall-clock time while the app runs in UTC.
            $nowInManila = now('Asia/Manila')->format('Y-m-d H:i:s');

            foreach (DB::table('service_requests')->whereNull('industry_id')->orderBy('id')->lazyById() as $post) {
                $industryId = $industries[$post->industry] ?? throw new RuntimeException(
                    "Service request {$post->id} has an unknown industry \"{$post->industry}\"."
                );
                $names = json_decode($post->tasks ?? '[]', true) ?: [];
                $taskIds = DB::table('tasks')->where('industry_id', $industryId)->whereIn('name', $names)->pluck('id', 'name');
                foreach ($names as $name) {
                    if (!isset($taskIds[$name])) {
                        throw new RuntimeException("Service request {$post->id} has task \"{$name}\" with no match in industry \"{$post->industry}\".");
                    }
                }
                if (!$names) {
                    throw new RuntimeException("Service request {$post->id} has no tasks.");
                }

                DB::table('service_requests')->where('id', $post->id)->update([
                    'industry_id' => $industryId,
                    'title' => mb_substr(implode(', ', $names), 0, 100),
                    'pay_type' => 'fixed',
                    'workers_needed' => 1,
                    'work_setup' => 'onsite',
                    'status' => $post->scheduled_at < $nowInManila ? 'closed' : 'open',
                ]);
                DB::table('service_request_task')->insertOrIgnore(
                    array_map(fn ($id) => ['service_request_id' => $post->id, 'task_id' => $id], array_values($taskIds->all()))
                );
            }
        });
    }

    public function down(): void
    {
        DB::table('service_request_task')->delete();
        DB::table('service_requests')->update(['industry_id' => null, 'title' => null, 'pay_type' => null, 'work_setup' => null]);
    }
};
