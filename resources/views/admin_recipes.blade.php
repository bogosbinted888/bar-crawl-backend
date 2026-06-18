<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>酒精路跑 - 超商酒譜管理後台</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen p-8">

    <div class="max-w-7xl mx-auto">
        <h1 class="text-3xl font-bold mb-8 text-yellow-400 border-b border-gray-700 pb-4">🍻 酒精路跑 APP - 超商酒譜 CRUD 後台</h1>

        @if(session('success'))
            <div class="bg-green-600 text-white p-4 rounded-lg mb-6 shadow-md" id="flash-message">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            
            <div class="bg-gray-800 p-6 rounded-xl shadow-lg h-fit lg:col-span-1">
                <h2 class="text-xl font-semibold mb-4 text-green-400" id="form-title">✨ 上架新特調</h2>
                
                <form id="recipe-form" action="{{ route('admin.recipes.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div id="method-field"></div>

                    <div>
                        <label class="block text-sm font-medium mb-1">調酒名稱</label>
                        <input type="text" id="input-name" name="name" required class="w-full bg-gray-700 rounded p-2 text-white border border-gray-600 focus:outline-none focus:border-green-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">主要酒款</label>
                        <input type="text" id="input-base" name="base_alcohol" required class="w-full bg-gray-700 rounded p-2 text-white border border-gray-600 focus:outline-none focus:border-green-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">搭配飲料</label>
                        <input type="text" id="input-mixer" name="mixer" required class="w-full bg-gray-700 rounded p-2 text-white border border-gray-600 focus:outline-none focus:border-green-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">調配比例</label>
                        <input type="text" id="input-ratio" name="ratio" required class="w-full bg-gray-700 rounded p-2 text-white border border-gray-600 focus:outline-none focus:border-green-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">飲用難度</label>
                        <select id="input-difficulty" name="difficulty" class="w-full bg-gray-700 rounded p-2 text-white border border-gray-600 focus:outline-none focus:border-green-500">
                            <option value="🌟">🌟</option>
                            <option value="🌟🌟">🌟🌟</option>
                            <option value="🌟🌟🌟">🌟🌟🌟</option>
                            <option value="🌟🌟🌟🌟">🌟🌟🌟🌟</option>
                            <option value="🌟🌟🌟🌟🌟">🌟🌟🌟🌟🌟</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">步驟說明</label>
                        <textarea id="input-steps" name="steps" rows="4" required class="w-full bg-gray-700 rounded p-2 text-white border border-gray-600 focus:outline-none focus:border-green-500"></textarea>
                    </div>
                    
                    <div class="space-y-2">
                        <button type="submit" id="submit-btn" class="w-full bg-green-600 hover:bg-green-500 text-white font-bold py-2 px-4 rounded transition duration-200">
                            🚀 確認上架酒譜
                        </button>
                        <button type="button" id="cancel-btn" onclick="resetForm()" class="w-full bg-gray-600 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded transition duration-200 hidden">
                            取消編輯
                        </button>
                    </div>
                </form>
            </div>

            <div class="lg:col-span-3 bg-gray-800 p-6 rounded-xl shadow-lg">
                <h2 class="text-xl font-semibold mb-4 text-blue-400">📋 目前資料庫現有酒譜 (共 {{ $recipes->count() }} 款)</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-700 text-gray-400 text-sm">
                                <th class="pb-3 font-medium">名稱</th>
                                <th class="pb-3 font-medium">配方組合</th>
                                <th class="pb-3 font-medium">比例</th>
                                <th class="pb-3 font-medium">難度</th>
                                <th class="pb-3 font-medium text-center">操作</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700 text-sm">
                            @foreach($recipes as $recipe)
                                <tr class="hover:bg-gray-700/50 transition">
                                    <td class="py-3 font-semibold text-yellow-300">{{ $recipe->name }}</td>
                                    <td class="py-3">
                                        <span class="text-red-300">{{ $recipe->base_alcohol }}</span> 
                                        <span class="text-gray-400">+</span> 
                                        <span class="text-blue-300">{{ $recipe->mixer }}</span>
                                    </td>
                                    <td class="py-3 text-gray-300">{{ $recipe->ratio }}</td>
                                    <td class="py-3 text-orange-400">{{ $recipe->difficulty }}</td>
                                    <td class="py-3 text-center space-x-2 flex justify-center items-center">
                                        <button onclick="editRecipe({{ json_encode($recipe) }})" class="bg-blue-600 hover:bg-blue-500 text-white px-2 py-1 rounded text-xs transition">
                                            ✏️ 編輯
                                        </button>
                                        
                                        <form action="{{ route('admin.recipes.destroy', $recipe->id) }}" method="POST" onsubmit="return confirm('確定要永久刪除這款超商特調嗎？')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-600 hover:bg-red-500 text-white px-2 py-1 rounded text-xs transition">
                                                🗑️ 刪除
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <script>
        const originalAction = "{{ route('admin.recipes.store') }}";

        function editRecipe(recipe) {
            // 1. 修改表單標題與按鈕文字
            document.getElementById('form-title').innerText = "✏️ 編輯酒譜：" + recipe.name;
            document.getElementById('form-title').classList.replace('text-green-400', 'text-blue-400');
            document.getElementById('submit-btn').innerText = "💾 儲存修改";
            document.getElementById('submit-btn').classList.replace('bg-green-600', 'bg-blue-600');
            document.getElementById('submit-btn').classList.replace('hover:bg-green-500', 'hover:bg-blue-500');
            document.getElementById('cancel-btn').classList.remove('hidden');

            // 2. 將動態 Action 改為 update 的 URL，並塞入 @method('PUT')
            document.getElementById('recipe-form').action = "/admin/recipes/" + recipe.id;
            document.getElementById('method-field').innerHTML = '<input type="hidden" name="_method" value="PUT">';

            // 3. 把舊資料塞回 Input
            document.getElementById('input-name').value = recipe.name;
            document.getElementById('input-base').value = recipe.base_alcohol;
            document.getElementById('input-mixer').value = recipe.mixer;
            document.getElementById('input-ratio').value = recipe.ratio;
            document.getElementById('input-difficulty').value = recipe.difficulty;
            document.getElementById('input-steps').value = recipe.steps;

            // 滾動到最上方方便編輯
            window.scrollTo({top: 0, behavior: 'smooth'});
        }

        function resetForm() {
            // 還原表單狀態為「新增」
            document.getElementById('form-title').innerText = "✨ 上架新特調";
            document.getElementById('form-title').classList.replace('text-blue-400', 'text-green-400');
            document.getElementById('submit-btn').innerText = "🚀 確認上架酒譜";
            document.getElementById('submit-btn').classList.replace('bg-blue-600', 'bg-green-600');
            document.getElementById('submit-btn').classList.replace('hover:bg-blue-500', 'hover:bg-green-500');
            document.getElementById('cancel-btn').classList.add('hidden');

            document.getElementById('recipe-form').action = originalAction;
            document.getElementById('method-field').innerHTML = '';

            document.getElementById('recipe-form').reset();
        }
    </script>
</body>
</html>