<?php

use App\Http\Controllers\RecipeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// 後台管理首頁
Route::get('/admin/recipes', [RecipeController::class, 'index'])->name('admin.recipes.index');

// 處理新增酒譜的表單提交
Route::post('/admin/recipes', [RecipeController::class, 'store'])->name('admin.recipes.store');

// 修改與刪除路由
Route::put('/admin/recipes/{id}', [RecipeController::class, 'update'])->name('admin.recipes.update');
Route::delete('/admin/recipes/{id}', [RecipeController::class, 'destroy'])->name('admin.recipes.destroy');