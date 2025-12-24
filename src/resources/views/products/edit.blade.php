@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="page-title">商品編集</h2>

    {{-- バリデーションエラー表示 --}}
    @if ($errors->any())
        <div class="error-box">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="edit-form">
        @csrf
       
        {{-- 商品名 --}}
        <div class="form-group">
            <label>商品名</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}">
        </div>

        {{-- 価格 --}}
        <div class="form-group">
            <label>価格</label>
            <input type="number" name="price" value="{{ old('price', $product->price) }}">
        </div>

        {{-- 現在の画像 --}}
        <div class="form-group">
            <label>現在の画像</label>
            <div class="current-image">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" width="200">
            </div>
        </div>

        {{-- 新しい画像のアップロード --}}
        <div class="form-group">
            <label>新しい画像を選択</label>
            <input type="file" name="image">
        </div>

        {{-- 説明文 --}}
        <div class="form-group">
            <label>説明</label>
            <textarea name="description" rows="5">{{ old('description', $product->description) }}</textarea>
        </div>

        {{-- 季節（多対多の場合） --}}
        @if(isset($seasons))
            <div class="form-group">
                <label>季節</label>
                <div class="season-checkboxes">
                    @foreach($seasons as $season)
                        <label>
                            <input type="checkbox" name="seasons[]" value="{{ $season->id }}"
                                {{ $product->seasons->contains($season->id) ? 'checked' : '' }}>
                            {{ $season->name }}
                        </label>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- ボタン --}}
        <div class="form-buttons">
            <button type="submit" class="btn-update">更新する</button>
            <a href="{{ route('products.show', $product->id) }}" class="btn-back">戻る</a>
        </div>

    </form>

</div>

@endsection