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
        Schema::table('ingredients', function (Blueprint $table) {
            $table->string('name_en')->nullable()->after('name');
            $table->string('name_ja')->nullable()->after('name_en');
            $table->string('name_zh')->nullable()->after('name_ja');
            $table->string('name_vi')->nullable()->after('name_zh');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ingredients', function (Blueprint $table) {
            $table->dropColumn(['name_en', 'name_ja', 'name_zh', 'name_vi']);
        });
    }
};
