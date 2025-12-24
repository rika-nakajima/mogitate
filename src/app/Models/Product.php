<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    /**
     * 一括代入を許可するカラム
     */
    protected $fillable = [
        'name',
        'price',
        'image',
        'description',
    ];

    /**
     * Season（季節）との多対多リレーション
     */
    public function seasons()
    {
        return $this->belongsToMany(Season::class);
    }

    /**
     * 画像URLを取得するアクセサ
     * storage に保存した画像を public/storage/products から表示できるようにする
     */
    public function getImageUrlAttribute()
    {
        return asset('storage/products/' . $this->image);
    }
}