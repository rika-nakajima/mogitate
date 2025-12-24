<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>mogitate</title>

    {{-- CSS 読み込み --}}
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

    {{-- 共通ヘッダー --}}
    <header class="site-header">
        <div class="header-inner">
            <h1 class="logo">Mogitate</h1>
            <nav class="nav">
                <a href="{{ route('products.index') }}">商品一覧</a>
                <a href="{{ route('products.create') }}">商品追加</a>
            </nav>
        </div>
    </header>

    {{-- 各ページの内容 --}}
    <main>
        @yield('content')
    </main>

</body>
</html>