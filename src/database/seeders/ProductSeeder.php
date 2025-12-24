<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'キウイ',
                'price' => 800,
                'image' => 'kiwi.png',
                'description' => '甘みと酸味のバランスが良いキウイ。ビタミンCが豊富で美肌や疲労回復にもおすすめです。',
            ],
            [
                'name' => 'ストロベリー',
                'price' => 1200,
                'image' => 'strawberry.png',
                'description' => '完熟いちごを使用した人気商品。ビタミンCと食物繊維が豊富で腸内環境の改善にも役立ちます。',
            ],
            [
                'name' => 'オレンジ',
                'price' => 850,
                'image' => 'orange.png',
                'description' => '甘さと濃厚な果汁が魅力のネーブルオレンジ。酸味控えめで飲みやすい味わいです。',
            ],
            [
                'name' => 'スイカ',
                'price' => 700,
                'image' => 'watermelon.png',
                'description' => '甘くてみずみずしいスイカ。水分補給に最適で暑い日にぴったりのスムージーです。',
            ],
            [
                'name' => 'ピーチ',
                'price' => 1000,
                'image' => 'peach.png',
                'description' => '香り豊かでとろける甘さのピーチ。ビタミンEが豊富で健康維持にもおすすめです。',
            ],
            [
                'name' => 'シャインマスカット',
                'price' => 1400,
                'image' => 'muscat.png',
                'description' => '爽やかな香りと上品な甘みが特徴。疲労回復にも役立つ人気のフルーツです。',
            ],
            [
                'name' => 'パイナップル',
                'price' => 800,
                'image' => 'pineapple.png',
                'description' => '甘酸っぱく香り豊かなパイナップル。国産のものを使用し、バランスの良い味わいです。',
            ],
            [
                'name' => 'ブドウ',
                'price' => 1100,
                'image' => 'grapes.png',
                'description' => '人気の巨峰を使用。高い糖度とほどよい酸味が魅力で、鮮やかな色合いも楽しめます。',
            ],
            [
                'name' => 'バナナ',
                'price' => 600,
                'image' => 'banana.png',
                'description' => '栄養満点で濃厚な甘みが楽しめるバナナ。ダイエット中の方にもおすすめです。',
            ],
            [
                'name' => 'メロン',
                'price' => 900,
                'image' => 'melon.png',
                'description' => '香りが良くジューシーなメロン。上品な甘さでむくみ解消にも役立つスムージーです。',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}