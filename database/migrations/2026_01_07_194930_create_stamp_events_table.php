<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('stamp_events', function (Blueprint $table) {
            $table->id();
            $table->string('title')->default('스탬프 투어');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->unsignedInteger('target_count')->default(8);

            $table->string('reward_title')->nullable();
            $table->text('reward_text')->nullable();

            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stamp_events');
    }
};
