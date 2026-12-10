@extends('user.layouts.app')

@section('title', 'ホーム')

@section('content')
    <div class="p-home__header">
        <h1 class="p-home__title">ホーム</h1>
    </div>

    <div class="p-home__grid">
        @foreach ($rooms as $room)
            <div class="c-product-card">
                <h2 class="c-product-card__name">{{ $room->name }}</h2>
                <img src="{{ $room->image_url }}" alt="{{ $room->name }}" class="c-product-card__image">
                <p class="c-product-card__description">{{ $room->description }}</p>
                @foreach ($room->tags as $tag)
                    <span class="c-product-card__tag">#{{ $tag->name }}</span>
                @endforeach
            </div>
        @endforeach
    </div>

    <a href="{{ route('search') }}" class="p-home__link">検索</a>
@endsection
