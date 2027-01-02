<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    // The catalog migration closed old posts whose start had passed. As open posts they are expired, so their
    // employers can set a new date. Closing a post by hand changes updated_at, so those posts stay closed.
    public function up(): void
    {
        DB::table('service_requests')->where('status', 'closed')->whereNotNull('industry')
            ->whereColumn('updated_at', 'created_at')->update(['status' => 'open']);
    }

    public function down(): void
    {
        // The reopened posts cannot be told apart from other open posts.
    }
};
