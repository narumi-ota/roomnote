@extends('user.layouts.app')

@section('title', '会員登録')

@section('content')
    <div class="p-auth">
        <div class="p-auth__header">
            <h1 class="p-auth__title">会員登録</h1>
            <p class="p-auth__lead">新規アカウントを作成します</p>
        </div>

        <div class="c-card c-card--auth">
            <form method="POST" action="{{ route('register') }}" class="c-form">
                @csrf

                <div class="c-form__group">
                    <label for="name" class="c-form__label">お名前</label>
                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        autocomplete="name"
                        class="c-form__input @error('name') is-error @enderror"
                    >
                    @error('name')
                        <p class="c-form__error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="c-form__group">
                    <label for="email" class="c-form__label">メールアドレス</label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        class="c-form__input @error('email') is-error @enderror"
                    >
                    @error('email')
                        <p class="c-form__error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="c-form__group">
                    <label for="password" class="c-form__label">パスワード</label>
                    <input
                        type="password"
                        name="password"
                        id="password"
                        required
                        autocomplete="new-password"
                        class="c-form__input @error('password') is-error @enderror"
                    >
                    @error('password')
                        <p class="c-form__error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="c-form__group">
                    <label for="password_confirmation" class="c-form__label">パスワード（確認）</label>
                    <input
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        required
                        autocomplete="new-password"
                        class="c-form__input"
                    >
                </div>

                <button type="submit" class="c-btn c-btn--submit">
                    登録する
                </button>
            </form>

            <p class="c-form__footer">
                既にアカウントをお持ちの方は
                <a href="{{ route('login') }}" class="c-form__link c-form__link--accent">ログイン</a>
            </p>
        </div>
    </div>
@endsection
