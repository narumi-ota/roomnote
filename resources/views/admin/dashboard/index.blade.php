@extends('admin.layouts.app')

@section('title', 'ダッシュボード')

@section('content')
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([
            ['label' => '商品数', 'value' => '0', 'color' => 'indigo'],
            ['label' => 'タグ数', 'value' => '0', 'color' => 'emerald'],
            ['label' => '在庫アラート', 'value' => '0', 'color' => 'amber'],
            ['label' => '未処理注文', 'value' => '0', 'color' => 'rose'],
        ] as $stat)
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-gray-500">{{ $stat['label'] }}</p>
                <p class="mt-2 text-3xl font-bold text-gray-900">{{ $stat['value'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-8 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-gray-900">ようこそ、{{ auth()->user()->name }} さん</h2>
        <p class="mt-2 text-sm text-gray-500">
            左のメニューから各管理画面にアクセスできます。
        </p>
    </div>
@endsection
