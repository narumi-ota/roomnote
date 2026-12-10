@extends('user.layouts.app')

@section('title', 'マイページ')

@section('content')
    <div class="p-mypage__header">
        <h1 class="p-mypage__title">マイページ</h1>
        <p class="p-mypage__lead">アカウント情報の確認</p>
    </div>

    <div class="p-mypage__grid">
        <div class="c-card p-mypage__main">
            <h2 class="c-card__title">会員情報</h2>

            <dl class="p-mypage__list">
                <div class="p-mypage__item">
                    <dt class="p-mypage__term">お名前</dt>
                    <dd class="p-mypage__desc">{{ $user->name }}</dd>
                </div>
                <div class="p-mypage__item">
                    <dt class="p-mypage__term">メールアドレス</dt>
                    <dd class="p-mypage__desc">{{ $user->email }}</dd>
                </div>
                <div class="p-mypage__item">
                    <dt class="p-mypage__term">登録日</dt>
                    <dd class="p-mypage__desc">{{ $user->created_at->format('Y年n月j日') }}</dd>
                </div>
            </dl>
        </div>

        <div class="p-mypage__aside">
            <div class="c-card">
                <h2 class="c-card__title">注文履歴</h2>
                <p class="c-card__text">注文履歴はまだありません</p>
            </div>

            <div class="c-card">
                <h2 class="c-card__title">アカウント設定</h2>
                <p class="c-card__text">プロフィール編集・パスワード変更は今後追加予定です</p>
            </div>
        </div>
    </div>
@endsection
