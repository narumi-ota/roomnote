<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', '管理画面') - ROOMNOTE</title>

    @fonts
    @vite(['resources/css/admin.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 antialiased">
    <div class="flex min-h-screen">
        <aside class="fixed inset-y-0 left-0 z-30 flex w-64 flex-col border-r border-gray-200 bg-white">
            <div class="flex h-16 items-center border-b border-gray-200 px-6">
                <a href="{{ route('admin.dashboard') }}" class="text-lg font-semibold tracking-tight text-gray-900">
                    ROOMNOTE
                </a>
            </div>

            <nav class="flex-1 space-y-1 overflow-y-auto p-4">
                @php
                    $navItems = [
                        ['route' => 'admin.dashboard', 'label' => 'ダッシュボード', 'icon' => 'dashboard'],
                        ['route' => 'admin.products.index', 'label' => '商品管理', 'icon' => 'products'],
                        ['route' => 'admin.tags.index', 'label' => 'タグ管理', 'icon' => 'tags'],
                        ['route' => 'admin.stocks.index', 'label' => '在庫管理', 'icon' => 'stocks'],
                        ['route' => 'admin.orders.index', 'label' => '注文管理', 'icon' => 'orders'],
                    ];
                @endphp

                @foreach ($navItems as $item)
                    @php
                        $isActive = request()->routeIs($item['route']);
                    @endphp
                    <a
                        href="{{ route($item['route']) }}"
                        @class([
                            'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition-colors',
                            'bg-indigo-50 text-indigo-700' => $isActive,
                            'text-gray-600 hover:bg-gray-100 hover:text-gray-900' => ! $isActive,
                        ])
                    >
                        @include('admin.components.nav-icon', ['icon' => $item['icon'], 'active' => $isActive])
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="border-t border-gray-200 p-4">
                <div class="mb-3 truncate px-3 text-sm text-gray-500">
                    {{ auth()->user()->name }}
                </div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-gray-600 transition-colors hover:bg-gray-100 hover:text-gray-900"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                        </svg>
                        ログアウト
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex flex-1 flex-col pl-64">
            <header class="sticky top-0 z-20 flex h-16 items-center border-b border-gray-200 bg-white/80 px-8 backdrop-blur-sm">
                <h1 class="text-xl font-semibold text-gray-900">@yield('title')</h1>
            </header>

            <main class="flex-1 p-8">
                @if (session('success'))
                    <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                        {{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
