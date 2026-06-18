<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\AuthController;

// 註冊與登入帳號
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// 抓取所有酒譜列表
Route::get('/recipes', [ApiController::class, 'getRecipes']);

// 「隨機抽一款」超商酒譜（盲盒大冒險功能）
Route::get('/recipes/random', [ApiController::class, 'getRandomRecipe']);

// 遊戲結束後，接收手機上傳的「酒精路跑英雄榜戰績」
Route::post('/game-logs', [ApiController::class, 'storeGameLog']);

// 取得所有已收藏的酒譜
Route::get('/favorites', [FavoriteController::class, 'index']);

// 收藏某款酒譜
Route::post('/favorites', [FavoriteController::class, 'store']);

// 取消收藏某款酒譜
Route::delete('/favorites/{recipe_id}', [FavoriteController::class, 'destroy']);