<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Recipe;

class RecipeSeeder extends Seeder
{
    public function run(): void
    {
        $recipes = [
            ['name' => '窮人長島冰茶', 'base_alcohol' => '金牌台灣啤酒', 'mixer' => '純喫茶檸檬紅茶', 'ratio' => '啤酒 1 : 紅茶 1', 'steps' => '純喫茶先喝一半，直接將金牌台啤加滿，混勻後即成經典神水。', 'difficulty' => '🌟'],
            ['name' => '超商野格炸彈', 'base_alcohol' => '野格利口酒(小樣酒)', 'mixer' => 'Red Bull 能量飲料', 'ratio' => '野格 1瓶 : 紅牛 1罐', 'steps' => '紅牛喝兩口，把野格小樣酒整瓶直接倒扣進紅牛罐中。', 'difficulty' => '🌟🌟🌟'],
            ['name' => '失身小清新', 'base_alcohol' => '真露燒酒(原味)', 'mixer' => '美麗果柳橙汁', 'ratio' => '燒酒 1 : 柳橙汁 2', 'steps' => '加入冰塊效果更佳，柳橙的甜味會完全蓋過燒酒的酒精味，小心後勁。', 'difficulty' => '🌟🌟'],
            ['name' => '大人味西西里', 'base_alcohol' => '威士忌(小樣酒)', 'mixer' => '7-11 檸檬氣泡咖啡', 'ratio' => '威士忌 1瓶 : 咖啡 1杯', 'steps' => '將買好的檸檬氣泡咖啡喝一口，直接倒入整瓶威士忌小樣酒。', 'difficulty' => '🌟🌟'],
            ['name' => '阿嬤的感冒藥', 'base_alcohol' => '保力達B', 'mixer' => '黑松沙士', 'ratio' => '保力達 1 : 沙士 1', 'steps' => '台灣勞工階級神水，沙士的氣泡感能完美中和保力達的藥味。', 'difficulty' => '🌟🌟🌟🌟'],
            ['name' => '初戀的滋味', 'base_alcohol' => '臺虎精釀(隨意口味)', 'mixer' => '養樂多', 'ratio' => '啤酒 2 : 養樂多 1', 'steps' => '多多酸甜配上啤酒花香，完全沒有苦味，適合第一站熱身。', 'difficulty' => '🌟'],
            ['name' => '京都微醺夜', 'base_alcohol' => '三得利角瓶威士忌(小樣酒)', 'mixer' => 'CC樂檸檬氣泡水', 'ratio' => '威士忌 1 : 氣泡水 3', 'steps' => '超商極速版 Highball，檸檬酸度跟威士忌是絕配。', 'difficulty' => '🌟🌟'],
            ['name' => '廟口紅茶冰', 'base_alcohol' => '沃特卡(Vodka小樣酒)', 'mixer' => '麥香紅茶', 'ratio' => 'Vodka 1瓶 : 麥香 1罐', 'steps' => '銅板價神調酒，麥香紅茶甜度高，能完美壓制 Vodka 的工業酒精味。', 'difficulty' => '🌟'],
            ['name' => '少女心噴發', 'base_alcohol' => '冰火(葡萄口味)', 'mixer' => '純喫茶鮮柚綠茶', 'ratio' => '冰火 1 : 綠茶 1', 'steps' => '雙重果香疊加，完全像在喝果汁，不知不覺就走到下一站。', 'difficulty' => '🌟'],
            ['name' => '工頭特調', 'base_alcohol' => '保力達B', 'mixer' => '莎莎亞椰奶', 'ratio' => '保力達 1 : 椰奶 1', 'steps' => '聽說這叫「泰國威士忌」，椰奶的濃郁會讓整體口感變得像奶酒。', 'difficulty' => '🌟🌟🌟🌟'],
            ['name' => '綠島小夜曲', 'base_alcohol' => '真露燒酒(青葡萄)', 'mixer' => '雪碧', 'ratio' => '燒酒 1 : 雪碧 1', 'steps' => '經典韓式混酒，葡萄香氣搭配雪碧氣泡，路跑消暑首選。', 'difficulty' => '🌟🌟'],
            ['name' => '熱帶風情烏龍', 'base_alcohol' => '琴酒(Gin小樣酒)', 'mixer' => '原萃烏龍茶', 'ratio' => '琴酒 1 : 烏龍茶 2', 'steps' => '琴酒的草本杜松子香與烏龍茶葉香結合，意外地非常有質感。', 'difficulty' => '🌟🌟'],
            ['name' => '斷片奶茶', 'base_alcohol' => '貝禮詩奶酒(小樣酒)', 'mixer' => '義美奶茶', 'ratio' => '奶酒 1瓶 : 奶茶 1瓶', 'steps' => '雙重奶香，甜度爆表，但是熱量跟酒精濃度也同樣爆表。', 'difficulty' => '🌟🌟🌟'],
            ['name' => '醉後多那之', 'base_alcohol' => '貝禮詩奶酒(小樣酒)', 'mixer' => 'Let\'s Café熱美式', 'ratio' => '奶酒 1瓶 : 咖啡 1杯', 'steps' => '冬日酒精路跑特化型，直接變成愛爾蘭咖啡，暖胃又暖心。', 'difficulty' => '🌟🌟'],
            ['name' => '梅子氣泡彈', 'base_alcohol' => 'CHOYA梅酒(小樣酒)', 'mixer' => '維他露P', 'ratio' => '梅酒 1瓶 : 維他露P 1罐', 'steps' => '梅子的酸甜與維他露P的維他命氣泡結合，像極了高級居酒屋的沙瓦。', 'difficulty' => '🌟'],
            ['name' => '夜店風多多綠', 'base_alcohol' => '沃特卡(Vodka小樣酒)', 'mixer' => '生活多多綠茶', 'ratio' => 'Vodka 1瓶 : 多多綠 2瓶', 'steps' => '把居酒屋最受歡迎的多多綠特調直接搬到超商門口。', 'difficulty' => '🌟🌟'],
            ['name' => '魔幻青草茶', 'base_alcohol' => '野格利口酒(小樣酒)', 'mixer' => '黑松青草茶', 'ratio' => '野格 1 : 青草茶 2', 'steps' => '中西方兩大青草巫術的結合，喝下去極度退火(？)，後勁極強。', 'difficulty' => '🌟🌟🌟🌟🌟'],
            ['name' => '貴妃醉酒', 'base_alcohol' => '金牌台灣啤酒', 'mixer' => '美麗果荔枝汁', 'ratio' => '啤酒 2 : 荔枝汁 1', 'steps' => '荔枝的甜完美覆蓋啤酒的苦澀，瞬間變成頂級荔枝生啤酒。', 'difficulty' => '🌟'],
            ['name' => '古早味調情', 'base_alcohol' => '琴酒(Gin小樣酒)', 'mixer' => '蘆筍汁', 'ratio' => '琴酒 1 : 蘆筍汁 2', 'steps' => '非常地成本土玩法，蘆筍汁的草本甜能跟琴酒完美融合，試過都說讚。', 'difficulty' => '🌟🌟'],
            ['name' => '地獄列車', 'base_alcohol' => '高粱酒(38度小樣酒)', 'mixer' => '維他露P', 'ratio' => '高粱 1 : 維他露P 1', 'steps' => '酒精路跑的終點站專用，高粱的辛辣會被維他露P稍微壓制，但喝完必躺。', 'difficulty' => '🌟🌟🌟🌟🌟']
        ];

        foreach ($recipes as $recipe) {
            Recipe::create($recipe);
        }
    }
}