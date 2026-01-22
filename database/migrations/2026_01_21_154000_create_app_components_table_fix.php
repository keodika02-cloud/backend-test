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
        Schema::create('app_components', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type'); // header, footer, card, button, etc.
            $table->string('style_token')->nullable();
            $table->text('data_source')->nullable();
            $table->json('properties')->nullable(); // Extra config
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app_components');
    }
};
