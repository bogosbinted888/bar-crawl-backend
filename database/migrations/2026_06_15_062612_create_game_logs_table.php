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
        Schema::create('game_logs', function (Blueprint $table) {
            $table->id();
            $table->string('team_name');      // 隊伍或局的名稱 (例如：週一瘋狂團)
            $table->integer('total_stores');  // 總共挑戰了幾間超商
            $table->string('mvp_drinker');    // 全場喝最多的酒王 (由隊長勾選)
            $table->string('vomit_king');     // 倒地或吐最多次的倒楣鬼
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('game_logs');
    }
};
