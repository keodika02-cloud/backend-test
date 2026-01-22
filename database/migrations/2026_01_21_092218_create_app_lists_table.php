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
        Schema::create('app_lists', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // e.g. PRODUCTS
            $table->string('name'); // e.g. Danh sách sản phẩm
            $table->string('type')->default('static'); // static, model, api
            $table->json('items')->nullable(); // The static data
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app_lists');
    }
};
