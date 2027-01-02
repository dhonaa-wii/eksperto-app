<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const COLUMNS = [
        'title', 'industry_id', 'other_task', 'experience_level', 'work_setup',
        'region_code', 'area_code', 'city_code', 'barangay_code', 'street',
        'duration_value', 'duration_unit', 'workers_needed', 'pay_type', 'materials',
        'provides_meals', 'provides_transport', 'status',
    ];

    public function up(): void
    {
        Schema::table('service_requests', function (Blueprint $table) {
            $table->string('title', 100)->nullable()->after('user_id');
            $table->foreignId('industry_id')->nullable()->after('title')->constrained()->restrictOnDelete();
            $table->string('other_task', 100)->nullable()->after('industry_id');
            $table->string('experience_level', 20)->nullable();
            $table->string('work_setup', 10)->nullable();
            $table->string('region_code', 12)->nullable();
            $table->string('area_code', 12)->nullable();
            $table->string('city_code', 12)->nullable();
            $table->string('barangay_code', 12)->nullable();
            $table->string('street', 255)->nullable();
            $table->unsignedSmallInteger('duration_value')->nullable();
            $table->string('duration_unit', 10)->nullable();
            $table->unsignedTinyInteger('workers_needed')->default(1);
            $table->string('pay_type', 10)->nullable();
            $table->string('materials', 20)->nullable();
            $table->boolean('provides_meals')->nullable();
            $table->boolean('provides_transport')->nullable();
            $table->string('status', 10)->default('open');
            $table->index(['user_id', 'status']);
        });

        // The legacy columns stay for now so old posts keep their original values.
        Schema::table('service_requests', function (Blueprint $table) {
            $table->string('industry')->nullable()->change();
            $table->json('tasks')->nullable()->change();
            $table->string('location', 500)->nullable()->change();
        });
    }

    public function down(): void
    {
        // The legacy columns are left nullable: rows saved without them could not be made required again safely.
        Schema::table('service_requests', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'status']);
            $table->dropConstrainedForeignId('industry_id');
            $table->dropColumn(array_diff(self::COLUMNS, ['industry_id']));
        });
    }
};
