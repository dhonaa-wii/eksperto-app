<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Drafts may be saved before the start or the pay is known.
    public function up(): void
    {
        Schema::table('service_requests', function (Blueprint $table) {
            $table->dateTime('scheduled_at')->nullable()->change();
            $table->decimal('price', 12, 2)->nullable()->change();
        });
    }

    // Left nullable: drafts saved without a start or pay could not be made required again safely.
    public function down(): void
    {
    }
};
