<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Support\Industries;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class IndustryTaskSeeder extends Seeder
{
    // Tasks that a worker can do remotely. "Others" is always allowed online; true means every task in the industry.
    public const ONLINE = [
        'retail' => ['Product Listing Upload'],
        'tourism' => ['Travel Itinerary Planning'],
        'education' => true,
        'writing' => true,
        'technical_services' => true,
        'technology' => ['except' => ['Computer Setup']],
        'creative' => ['except' => ['Photography', 'Videography']],
        'marketing' => ['except' => ['Product Photography', 'Sales Promotion']],
        'professional' => ['except' => ['File Digitization', 'Records Organization']],
    ];

    public static function canBeOnline(string $industry, string $task): bool
    {
        $rule = self::ONLINE[$industry] ?? [];

        return $task === Task::OTHERS || $rule === true
            || (isset($rule['except']) ? !in_array($task, $rule['except'], true) : in_array($task, $rule, true));
    }

    // Upserts by code and by (industry, name), so it is safe to run more than once.
    public function run(): void
    {
        $templates = require database_path('data/job-templates.php');
        $now = now();

        DB::table('industries')->upsert(array_map(fn ($code) => [
            'code' => $code, 'name' => Industries::NAMES[$code],
            'description_template' => $templates[$code]['industry'] ?? null,
            'is_active' => true, 'created_at' => $now, 'updated_at' => $now,
        ], array_keys(Industries::NAMES)), ['code'], ['name', 'description_template', 'is_active', 'updated_at']);

        $industryIds = DB::table('industries')->pluck('id', 'code');
        $tasks = [];
        foreach (Industries::NAMES as $code => $_) {
            foreach ([...Industries::TASKS[$code], Task::OTHERS] as $name) {
                $tasks[] = [
                    'industry_id' => $industryIds[$code], 'name' => $name,
                    'can_be_online' => self::canBeOnline($code, $name),
                    'description_template' => $templates[$code]['tasks'][$name] ?? null,
                    'is_active' => true, 'created_at' => $now, 'updated_at' => $now,
                ];
            }
        }
        DB::table('tasks')->upsert($tasks, ['industry_id', 'name'], ['can_be_online', 'description_template', 'is_active', 'updated_at']);
    }
}
