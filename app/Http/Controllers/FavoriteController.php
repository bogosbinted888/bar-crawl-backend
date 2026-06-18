<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favorite;

class FavoriteController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->query('user_id');

        if (!$userId) {
            return response()->json([], 200);
        }

        // 撈出該登入用戶的專屬收藏
        $favorites = Favorite::where('user_id', $userId)->get();
        return response()->json($favorites, 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'recipe_id' => 'required',
            'name' => 'required', // 
            'user_id' => 'required'
        ]);

        // 檢查該用戶是否重複收藏同一款酒譜
        $exists = Favorite::where('user_id', $request->user_id)
            ->where('recipe_id', $request->recipe_id)
            ->first();

        if ($exists) {
            return response()->json([
                'message' => '此酒譜已經在您的收藏夾中囉'
            ], 400);
        }

        // 寫入資料庫
        $favorite = Favorite::create([
            'user_id' => $request->user_id,
            'recipe_id' => $request->recipe_id,
            'name' => $request->name
        ]);

        return response()->json([
            'message' => '成功加入個人收藏',
            'data' => $favorite
        ], 201);
    }

    public function destroy(Request $request, $recipe_id)
    {
        $userId = $request->query('user_id');

        if (!$userId) {
            return response()->json(['message' => '未提供用戶資訊'], 400);
        }

        // 刪除必須限定是該用戶的收藏
        Favorite::where('user_id', $userId)
            ->where('recipe_id', $recipe_id)
            ->delete();

        return response()->json([
            'message' => '已從您的個人收藏中移除'
        ], 200);
    }
}