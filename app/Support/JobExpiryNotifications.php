<?php

namespace App\Support;

use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Ramsey\Uuid\Uuid;

class JobExpiryNotifications
{
    public const TYPE = 'job_expired';

    // Runs when the employer opens a page, so it needs no scheduled task on the server.
    public static function sync(User $employer): void
    {
        $rows = ServiceRequest::where('user_id', $employer->id)->expired()->get()->map(function (ServiceRequest $job) use ($employer) {
            $start = $job->scheduled_at->format('Y-m-d H:i:s');
            $expiredAt = $job->scheduled_at->shiftTimezone('Asia/Manila')->utc();

            return [
                // The same job and start always give the same id, so each expiry is stored only once.
                'id' => Uuid::uuid5(Uuid::NAMESPACE_URL, "job-expired:{$job->id}:{$start}")->toString(),
                'type' => self::TYPE,
                'notifiable_type' => $employer->getMorphClass(), 'notifiable_id' => $employer->id,
                'data' => json_encode(['service_request_id' => $job->id, 'title' => $job->title ?: implode(', ', $job->taskNames())]),
                'created_at' => $expiredAt, 'updated_at' => $expiredAt,
            ];
        })->all();
        if ($rows) {
            DB::table('notifications')->insertOrIgnore($rows);
        }
    }
}
