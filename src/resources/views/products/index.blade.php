@extends('layouts.app')

@section('content')

<div class="container">

    {{-- タイトル + 商品追加ボタン --}}
    <div class="header-row">
        <h2>商品一覧</h2>
        <a href="{{ route('products.create') }}" class="add-btn">商品を追加</a>
    </div>

    {{-- 検索 + 並び替え --}}
    <div class="search-row">

        {{-- 商品名検索 --}}
        <form action="{{ route('products.index') }}" method="GET" class="search-form">
            <input type="text" name="keyword" placeholder="商品名で検索" value="{{ request('keyword') }}">
            <button type="submit">検索</button>
        </form>

        {{-- 並び替え --}}
        <form action="{{ route('products.index') }}" method="GET" class="sort-form">
            <select name="sort" onchange="this.form.submit()">
                <option value="">価格順</option>
                <option value="asc"  {{ request('sort')=='asc' ? 'selected' : '' }}>安い順</option>
                <option value="desc" {{ request('sort')=='desc' ? 'selected' : '' }}>高い順</option>
            </select>
        </form>

    </div>

    {{-- ▼ 並び替えモーダル（仕様書対応） --}}
    @if(request('sort'))
    <div class="sort-modal">
        <div class="modal-content">

            {{-- ×ボタン（並び替えリセット） --}}
            <span class="close-btn" onclick="window.location='{{ route('products.index') }}'">&times;</span>

            <p class="modal-title">現在の並び替え条件</p>

            <p class="modal-condition">
                @if(request('sort') == 'asc')
                    安い順で表示中
                @elseif(request('sort') == 'desc')
                    高い順で表示中
                @endif
            </p>

        </div>
    </div>
    @endif
    {{-- ▲ モーダルここまで --}}

    
    {{-- 商品カード一覧 --}}
    <div class="product-grid">
        @foreach ($products as $product)
            <a href="{{ route('products.show', $product->id) }}" class="fruit-card">
                <img src="{{ asset('storage/products/' . $product->image) }}" alt="{{ $product->name }}">

                <div class="fruit-info">
                    <p class="fruit-name">{{ $product->name }}</p>
                    <p class="fruit-price">¥{{ number_format($product->price) }}</p>
                </div>
            </a>
        @endforeach
    </div>

    {{-- ページネーション --}}
    <div class="pagination">
        {{ $products->links('vendor.pagination.bootstrap-4') }}
    </div>

</div>

@endsection