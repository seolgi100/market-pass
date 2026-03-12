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
        Schema::create('stores', function (Blueprint $table) {
            $table->id();
            $table->string('building_id', 10);
            $table->integer('number');

            $table->string('name', 100);
            $table->text('description')->nullable();
            $table->string('category', 50);

            $table->string('phone', 20)->nullable();
            $table->string('opening_hours', 100)->nullable();
            $table->string('payment_methods', 100)->nullable();

            $table->timestamps();

            $table->foreign('building_id')->references('id')->on('buildings');
            $table->foreign('category')->references('id')->on('categories');

            $table->unique(['building_id', 'number']);

            $table->index('category');
            $table->index('building_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stores');
    }
};
