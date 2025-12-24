<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// 商品一覧
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

// 商品詳細
Route::get('/products/detail/{productId}', [ProductController::class, 'show'])->name('products.show');

// 商品登録（画面表示）
Route::get('/products/register', [ProductController::class, 'create'])->name('products.create');
// 商品登録（登録処理）
Route::post('/products/register', [ProductController::class, 'store'])->name('products.store');

// 商品更新（画面表示）
Route::get('/products/{productId}/update', [ProductController::class, 'edit'])->name('products.edit');
// 商品更新（更新処理）
Route::post('/products/{productId}/update', [ProductController::class, 'update'])->name('products.update');

// 検索
Route::get('/products/search', [ProductController::class, 'search'])->name('products.search');

// 削除
Route::delete('/products/{productId}/delete', [ProductController::class, 'destroy'])    ->name('products.delete');

Route::get('/', function () {
    return view('welcome');
});
