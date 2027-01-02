<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('service_requests', function (Blueprint $table) {
            $table->timestamp('published_at')->nullable();
        });
        // The publish time was not recorded before, so earlier posts use their creation time.
        DB::table('service_requests')->where('status', '!=', 'draft')->update(['published_at' => DB::raw('created_at')]);
    }

    public function down(): void
    {
        Schema::table('service_requests', function (Blueprint $table) {
            $table->dropColumn('published_at');
        });
    }
};
