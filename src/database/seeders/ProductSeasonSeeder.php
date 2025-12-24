<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Season;

class ProductSeasonSeeder extends Seeder
{
    public function run(): void
    {
        // DB から季節名 → ID のマッピングを作成
        $seasonMap = Season::pluck('id', 'name')->toArray();

        // 商品ごとの季節データ
        $productSeasons = [
            'キウイ' => ['秋', '冬'],
            'ストロベリー' => ['春'],
            'オレンジ' => ['冬'],
            'スイカ' => ['夏'],
            'ピーチ' => ['夏'],
            'シャインマスカット' => ['夏', '秋'],
            'パイナップル' => ['春', '夏'],
            'ブドウ' => ['夏', '秋'],
            'バナナ' => ['夏'],
            'メロン' => ['春', '夏'],
        ];

        foreach ($productSeasons as $productName => $seasons) {
            $product = Product::where('name', $productName)->first();

            if ($product) {
                // 季節名 → ID に変換（存在しない場合は除外）
                $seasonIds = array_map(function ($s) use ($seasonMap) {
                    return $seasonMap[$s] ?? null;
                }, $seasons);

                $seasonIds = array_filter($seasonIds);

                // 多対多の紐付け
                $product->seasons()->sync($seasonIds);
            }
        }
    }
}