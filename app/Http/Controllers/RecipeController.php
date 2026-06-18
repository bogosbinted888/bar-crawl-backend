<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recipe;

class RecipeController extends Controller
{
    // 1. 顯示後台首頁（包含清單與表單）
    public function index()
    {
        // 抓取所有酒譜，最新的排在最前面
        $recipes = Recipe::latest()->get();
        return view('admin_recipes', compact('recipes'));
    }

    // 2. 處理表單送出的「新增酒譜」請求
    public function store(Request $request)
    {
        // 驗證欄位是否都有填寫 
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'base_alcohol' => 'required|string|max:255',
            'mixer' => 'required|string|max:255',
            'ratio' => 'required|string|max:255',
            'steps' => 'required|string',
            'difficulty' => 'required|string',
        ]);

        // 寫入資料庫
        Recipe::create($validated);

        // 重導向回首頁，並帶上成功訊息 
        return redirect()->route('admin.recipes.index')->with('success', '新的超商酒譜上架成功！');
    }

    // 3. 處理「修改酒譜」的請求
    public function update(Request $request, $id)
    {
        $recipe = Recipe::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'base_alcohol' => 'required|string|max:255',
            'mixer' => 'required|string|max:255',
            'ratio' => 'required|string|max:255',
            'steps' => 'required|string',
            'difficulty' => 'required|string',
        ]);

        $recipe->update($validated);

        return redirect()->route('admin.recipes.index')->with('success', '酒譜修改成功！');
    }

    // 4. 處理「刪除酒譜」的請求
    public function destroy($id)
    {
        $recipe = Recipe::findOrFail($id);
        $recipe->delete();

        return redirect()->route('admin.recipes.index')->with('success', '酒譜已成功下架！');
    }
}