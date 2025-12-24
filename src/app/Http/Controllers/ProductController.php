<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Season;
use Illuminate\Http\Request;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;

class ProductController extends Controller
{
    /**
     * 商品一覧（検索・並び替え・ページネーション）
     */
    public function index(Request $request)
    {
        $keyword = $request->input('keyword');
        $sort = $request->input('sort');

        $query = Product::query();

        // 商品名検索（部分一致）
        if (!empty($keyword)) {
            $query->where('name', 'like', "%{$keyword}%");
        }

        // 並び替え
        if ($sort === 'asc') {
            $query->orderBy('price', 'asc');
        } elseif ($sort === 'desc') {
            $query->orderBy('price', 'desc');
        }

        // ページネーション（6件）
        $products = $query->paginate(6)->appends($request->query());

        return view('products.index', compact('products', 'keyword', 'sort'));
    }

    /**
     * 商品詳細
     */
    public function show($productId)
    {
        $product = Product::with('seasons')->findOrFail($productId);
        return view('products.show', compact('product'));
    }

    /**
     * 商品登録フォーム
     */
    public function create()
    {
        $seasons = Season::all();
        return view('products.create', compact('seasons'));
    }

    /**
     * 商品登録処理
     */
    public function store(StoreProductRequest $request)
    {
        $validated = $request->validated();

        // 画像保存（storage）
        $path = $request->file('image')->store('public/products');
        $imageName = basename($path);

        // 商品登録
        $product = Product::create([
            'name'        => $validated['name'],
            'price'       => $validated['price'],
            'image'       => $imageName,
            'description' => $validated['description'],
        ]);

        // 季節の紐付け（多対多）
        $product->seasons()->attach($validated['seasons']);

        return redirect()->route('products.index');
    }

    /**
     * 商品編集フォーム
     */
    public function edit($productId)
    {
        $product = Product::with('seasons')->findOrFail($productId);
        $seasons = Season::all();

        return view('products.edit', compact('product', 'seasons'));
    }

    /**
     * 商品更新処理
     */
    public function update(UpdateProductRequest $request, $productId)
    {
        $validated = $request->validated();

        $product = Product::findOrFail($productId);

        // 画像更新（新しい画像がある場合のみ）
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('public/products');
            $imageName = basename($path);
        } else {
            $imageName = $product->image;
        }

        // 商品更新
        $product->update([
            'name'        => $validated['name'],
            'price'       => $validated['price'],
            'image'       => $imageName,
            'description' => $validated['description'],
        ]);

        // 季節の更新（多対多）
        $product->seasons()->sync($validated['seasons']);

        return redirect()->route('products.index');
    }

    /**
     * 商品削除
     */
    public function destroy($productId)
    {
        $product = Product::findOrFail($productId);

        // 中間テーブル削除
        $product->seasons()->detach();

        // 商品削除
        $product->delete();

        return redirect()->route('products.index');
    }

    public function search(Request $request)
{
    $keyword = $request->input('keyword');

    $query = Product::query();

    if (!empty($keyword)) {
        $query->where('name', 'like', "%{$keyword}%");
    }

    $products = $query->paginate(6)->appends($request->query());

    return view('products.search', compact('products', 'keyword'));
}
}