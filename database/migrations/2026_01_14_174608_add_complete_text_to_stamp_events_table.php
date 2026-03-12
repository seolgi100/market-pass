<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stamp_events', function (Blueprint $table) {
            // reward_text 뒤에 완료 문구 컬럼 추가
            $table->text('complete_text')->nullable()->after('reward_text');
        });
    }

    public function down(): void
    {
        Schema::table('stamp_events', function (Blueprint $table) {
            $table->dropColumn('complete_text');
        });
    }
};
