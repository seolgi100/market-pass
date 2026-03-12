<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('stamp_event_store', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stamp_event_id')->constrained('stamp_events')->cascadeOnDelete();
            $table->foreignId('store_id')->constrained('stores')->cascadeOnDelete();
            $table->unsignedInteger('display_order')->nullable();
            $table->timestamps();

            $table->unique(['stamp_event_id', 'store_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stamp_event_store');
    }
};
