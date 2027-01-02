<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('industries', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name');
            $table->string('description_template', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('industry_id')->constrained()->restrictOnDelete();
            $table->string('name', 100);
            $table->boolean('can_be_online')->default(false);
            $table->string('description_template', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['industry_id', 'name']);
        });

        Schema::create('skills', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50)->unique();
            $table->timestamps();
        });

        Schema::create('service_request_task', function (Blueprint $table) {
            $table->foreignId('service_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('task_id')->constrained()->restrictOnDelete();
            $table->primary(['service_request_id', 'task_id']);
        });

        Schema::create('service_request_skill', function (Blueprint $table) {
            $table->foreignId('service_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('skill_id')->constrained()->restrictOnDelete();
            $table->primary(['service_request_id', 'skill_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_request_skill');
        Schema::dropIfExists('service_request_task');
        Schema::dropIfExists('skills');
        Schema::dropIfExists('tasks');
        Schema::dropIfExists('industries');
    }
};
