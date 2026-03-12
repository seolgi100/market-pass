<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('stamp_visits', function (Blueprint $table) {
            $table->unsignedBigInteger('event_id')->nullable()->after('user_session');

            $table->index(['user_session', 'event_id']);
            $table->index(['event_id', 'store_id']);

            $table->foreign('event_id')
                ->references('id')->on('stamp_events')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('stamp_visits', function (Blueprint $table) {
            $table->dropForeign(['event_id']);
            $table->dropIndex(['stamp_visits_user_session_event_id_index']);
            $table->dropIndex(['stamp_visits_event_id_store_id_index']);
            $table->dropColumn('event_id');
        });
    }
};

