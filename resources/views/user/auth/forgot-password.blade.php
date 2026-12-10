@extends('user.layouts.app')

@section('title', 'パスワード再設定')

@section('content')
    <div class="p-auth">
        <div class="p-auth__header">
            <h1 class="p-auth__title">パスワード再設定</h1>
            <p class="p-auth__lead">登録済みのメールアドレスを入力してください</p>
        </div>

        <div class="c-card c-card--auth">
            @if (session('status'))
                <div class="c-alert c-alert--success">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="c-form">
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
                        class="c-form__input c-form__input--main @error('email') is-error @enderror"
                    >
                    @error('email')
                        <p class="c-form__error">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="c-btn c-btn--main">
                    再設定リンクを送信
                </button>
            </form>

            <p class="c-form__footer">
                <a href="{{ route('login') }}" class="c-form__link">ログインに戻る</a>
            </p>
        </div>
    </div>
@endsection
