@extends('user.layouts.app')

@section('title', 'ログイン')

@section('content')
    <div class="p-auth">
        <div class="p-auth__header">
            <h1 class="p-auth__title">ログイン</h1>
            <p class="p-auth__lead">アカウント情報を入力してください</p>
        </div>

        <div class="c-card c-card--auth">
            <form method="POST" action="{{ route('login') }}" class="c-form">
                @csrf

                <div class="c-form__group">
                    <label for="email" class="c-form__label">メールアドレス</label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                        class="c-form__input @error('email') is-error @enderror"
                    >
                    @error('email')
                        <p class="c-form__error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="c-form__group">
                    <div class="c-form__row">
                        <label for="password" class="c-form__label">パスワード</label>
                        <a href="{{ route('password.request') }}" class="c-form__link">
                            パスワードをお忘れですか？
                        </a>
                    </div>
                    <input
                        type="password"
                        name="password"
                        id="password"
                        required
                        autocomplete="current-password"
                        class="c-form__input @error('password') is-error @enderror"
                    >
                    @error('password')
                        <p class="c-form__error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="c-form__check">
                    <input
                        type="checkbox"
                        name="remember"
                        id="remember"
                        value="1"
                        @checked(old('remember'))
                        class="c-form__checkbox"
                    >
                    <label for="remember" class="c-form__check-label">ログイン状態を保持する</label>
                </div>

                <button type="submit" class="c-btn c-btn--submit">
                    ログイン
                </button>
            </form>

            <p class="c-form__footer">
                アカウントをお持ちでない方は
                <a href="{{ route('register') }}" class="c-form__link c-form__link--accent">会員登録</a>
            </p>
        </div>
    </div>
@endsection
