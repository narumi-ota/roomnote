@extends('user.layouts.app')

@section('title', 'ホーム')

@section('content')
    <h1 class="sr-only">ホーム</h1>

    <div class="p-search">
        <aside class="p-search__sidebar">
            <form method="GET" action="{{ route('search') }}" class="p-search__form">
                <div class="p-search__panel">
                    <div class="p-search__scroll">
                        <h2 class="p-search__title">カテゴリ絞り込み</h2>
                        <div class="p-search__options">
                            <label class="p-search__option">
                                <input type="radio" name="category" value="" {{ empty($selectedCategoryId) ? 'checked' : '' }}>
                                <span>すべて</span>
                            </label>

                            @foreach ($categories as $category)
                                <label class="p-search__option">
                                    <input type="radio" name="category" value="{{ $category->id }}" {{ (string) $selectedCategoryId === (string) $category->id ? 'checked' : '' }}>
                                    <span>{{ $category->name }}</span>
                                </label>
                            @endforeach
                        </div>

                        <h2 class="p-search__title p-search__title--spaced">タグ絞り込み</h2>
                        <div class="p-search__options">
                            <label class="p-search__option">
                                <input type="radio" name="tag" value="" {{ empty($selectedTagId) ? 'checked' : '' }}>
                                <span>すべて</span>
                            </label>

                            @foreach ($tags as $tag)
                                <label class="p-search__option">
                                    <input type="radio" name="tag" value="{{ $tag->id }}" {{ (string) $selectedTagId === (string) $tag->id ? 'checked' : '' }}>
                                    <span>{{ $tag->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="p-search__actions">
                        <button type="submit" class="c-btn c-btn--dark">
                            絞り込む
                        </button>

                        @if ($selectedCategoryId || $selectedTagId)
                            <a href="{{ route('search') }}" class="p-search__clear">クリア</a>
                        @endif
                    </div>
                </div>
            </form>
        </aside>

        <div class="p-search__content">
            <div class="p-search__meta">
                <p>{{ $products->count() }}件の商品が見つかりました</p>
                <p>カテゴリー：{{ $selectedCategoryId ? $categories->find($selectedCategoryId)->name : 'すべて' }}</p>
                <p>タグ：{{ $selectedTagId ? '#' . $tags->find($selectedTagId)->name : 'すべて' }}</p>
            </div>

            <div class="p-search__grid">
                @forelse ($products as $product)
                    <div class="c-product-card">
                        <div class="c-product-card__category">
                            {{ $product->category?->name ?? '未分類' }}
                        </div>
                        <h2 class="c-product-card__name">{{ $product->name }}</h2>
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="c-product-card__image">
                        <p class="c-product-card__price">¥{{ number_format($product->price) }}</p>
                        @foreach ($product->tags as $tag)
                            <span class="c-product-card__tag">#{{ $tag->name }}</span>
                        @endforeach
                    </div>
                @empty
                    <div class="p-search__empty">
                        該当する商品はありません。
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
