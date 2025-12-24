@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="page-title">商品登録</h2>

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

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="create-form">
        @csrf

        {{-- 商品名 --}}
        <div class="form-group">
            <label>商品名</label>
            <input type="text" name="name" value="{{ old('name') }}">
        </div>

        {{-- 価格 --}}
        <div class="form-group">
            <label>価格</label>
            <input type="number" name="price" value="{{ old('price') }}">
        </div>

        {{-- 画像アップロード --}}
        <div class="form-group">
            <label>商品画像</label>
            <input type="file" name="image">
        </div>

        {{-- 説明文 --}}
        <div class="form-group">
            <label>説明</label>
            <textarea name="description" rows="5">{{ old('description') }}</textarea>
        </div>

        {{-- 季節（多対多） --}}
        <div class="form-group">
            <label>季節</label>
            <div class="season-checkboxes">
                @foreach($seasons as $season)
                    <label>
                        <input type="checkbox" name="seasons[]" value="{{ $season->id }}"
                            {{ in_array($season->id, old('seasons', [])) ? 'checked' : '' }}>
                        {{ $season->name }}
                    </label>
                @endforeach
            </div>
        </div>

        {{-- ボタン --}}
        <div class="form-buttons">
            <button type="submit" class="btn-submit">登録する</button>
            <a href="{{ route('products.index') }}" class="btn-back">戻る</a>
        </div>

    </form>

</div>

@endsection