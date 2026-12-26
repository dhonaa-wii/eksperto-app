<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('mobile', 24)->nullable();
            $table->string('account_type', 24)->nullable();
            $table->timestamp('terms_accepted_at')->nullable();
            $table->string('google_id')->nullable()->unique();
            $table->string('verification_digest')->nullable();
            $table->timestamp('verification_expires_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['google_id']);
            $table->dropColumn(['mobile', 'account_type', 'terms_accepted_at', 'google_id', 'verification_digest', 'verification_expires_at']);
        });
    }
};
