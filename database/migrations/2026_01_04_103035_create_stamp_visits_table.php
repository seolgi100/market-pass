<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stamp_visits', function (Blueprint $table) {
            $table->id();
            $table->string('user_session', 255);  // 세션 ID
            $table->foreignId('store_id')->constrained()->onDelete('cascade');
            $table->string('qr_token', 100);  // QR 검증용 토큰
            $table->timestamp('visited_at');
            $table->timestamps();
            
            // 같은 유저가 같은 점포 중복 방문 방지
            $table->unique(['user_session', 'store_id']);
            
            // 인덱스
            $table->index('user_session');
            $table->index('visited_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stamp_visits');
    }
};
