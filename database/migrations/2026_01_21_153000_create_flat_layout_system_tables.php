<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('app_styles', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->json('properties'); // JSON for visual props
            $table->timestamps();
        });

        Schema::create('app_actions', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('type');
            $table->string('target');
            $table->json('params')->nullable();
            $table->timestamps();
        });

        Schema::create('app_screens', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('title');
            $table->json('layout_config'); // Flat array of blocks
            $table->string('status')->default('draft'); // Added for completeness based on prev reqs
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app_screens');
        Schema::dropIfExists('app_actions');
        Schema::dropIfExists('app_styles');
    }
};
