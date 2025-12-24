@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="page-title">商品詳細</h2>

    <div class="detail-wrapper">

        {{-- 商品画像 --}}
        <div class="detail-image">
            <img src="{{ asset('storage/products/' . $product->image) }}" alt="{{ $product->name }}">
        </div>

        {{-- 商品情報 --}}
        <div class="detail-info">

            <h3 class="detail-name">{{ $product->name }}</h3>

            <p class="detail-price">¥{{ number_format($product->price) }}</p>

            {{-- 季節 --}}
            @if(isset($product->seasons))
                <p class="detail-season">
                    季節：
                    @foreach($product->seasons as $season)
                        <span class="season-tag">{{ $season->name }}</span>
                    @endforeach
                </p>
            @endif

            <p class="detail-description">{{ $product->description }}</p>

            {{-- 仕様書どおりのボタン配置 --}}
            <div class="detail-buttons">

                {{-- 戻る（グレー） --}}
                <a href="{{ route('products.index') }}" class="btn-back">戻る</a>

                {{-- 変更を保存（黄色） --}}
                <a href="{{ route('products.edit', $product->id) }}" class="btn-save">編集する</a>

                {{-- 削除（赤・右側） --}}
                <form action="{{ route('products.destroy', $product->id) }}" 
                      method="POST" 
                      class="delete-form"
                      onsubmit="return confirm('削除しますか？')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-delete">🗑</button>
                </form>

            </div>

        </div>

    </div>

</div>

@endsection