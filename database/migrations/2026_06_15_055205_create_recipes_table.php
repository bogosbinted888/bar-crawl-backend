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
        Schema::create('recipes', function (Blueprint $table) {
        $table->id();
        $table->string('name');           // 調酒名稱
        $table->string('base_alcohol');   // 基酒/主要酒款
        $table->string('mixer');          // 搭配飲料
        $table->string('ratio');          // 調配比例
        $table->text('steps');            // 步驟說明
        $table->string('difficulty')->default('正常'); // 難度
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recipes');
    }
};
