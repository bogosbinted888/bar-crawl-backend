<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recipe;
use App\Models\GameLog;

class ApiController extends Controller
{
    // 1. 回傳所有酒譜 JSON 給手機
    public function getRecipes()
    {
        $recipes = Recipe::all();
        // 回傳 JSON Response
        return response()->json($recipes, 200);
    }

    // 2. 隨機抽取一款酒譜 JSON（盲盒功能）
    public function getRandomRecipe()
    {
        // 隨機抓取一筆資料
        $randomRecipe = Recipe::inRandomOrder()->first();
        
        if (!$randomRecipe) {
            return response()->json(['message' => '目前資料庫沒有酒譜'], 404);
        }

        return response()->json($randomRecipe, 200);
    }

    // 3. 接收並儲存手機傳上來的戰績
    public function storeGameLog(Request $request)
    {
        // 驗證手機傳過來的資料格式
        $validated = $request->validate([
            'team_name' => 'required|string',
            'total_stores' => 'required|integer',
            'mvp_drinker' => 'required|string',
            'vomit_king' => 'required|string',
        ]);

        // 存入資料庫
        $log = GameLog::create($validated);

        return response()->json([
            'message' => '戰績已成功傳回伺服器！已列入全球酒精英雄榜。',
            'data' => $log
        ], 201); // 201 代表 Created 成功
    }

}