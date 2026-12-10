<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Roomnote'))</title>

    @fonts
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="l-body">
    <header class="l-header">
        <div class="l-header__inner">
            <a href="{{ url('/') }}" class="l-header__logo">
                ROOMNOTE
            </a>

            <nav class="l-header__nav">
                @auth
                    <a href="{{ route('mypage') }}" class="c-nav-link">
                        マイページ
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="c-nav-link">
                            ログアウト
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="c-nav-link">
                        ログイン
                    </a>
                    <a href="{{ route('register') }}" class="c-btn c-btn--primary">
                        会員登録
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="l-main">
        @if (session('success'))
            <div class="c-alert c-alert--success">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="l-footer">
        <div class="l-footer__inner">
            &copy; {{ date('Y') }} ROOMNOTE
        </div>
    </footer>
</body>
</html>
