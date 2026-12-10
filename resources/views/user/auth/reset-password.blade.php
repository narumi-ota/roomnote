@extends('user.layouts.app')

@section('title', '新しいパスワードの設定')

@section('content')
    <div class="p-auth">
        <div class="p-auth__header">
            <h1 class="p-auth__title">新しいパスワードの設定</h1>
            <p class="p-auth__lead">新しいパスワードを入力してください</p>
        </div>

        <div class="c-card c-card--auth">
            <form method="POST" action="{{ route('password.update') }}" class="c-form">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <div class="c-form__group">
                    <label for="email" class="c-form__label">メールアドレス</label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        value="{{ old('email', $email) }}"
                        required
                        autofocus
                        autocomplete="email"
                        class="c-form__input c-form__input--main @error('email') is-error @enderror"
                    >
                    @error('email')
                        <p class="c-form__error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="c-form__group">
                    <label for="password" class="c-form__label">新しいパスワード</label>
                    <input
                        type="password"
                        name="password"
                        id="password"
                        required
                        autocomplete="new-password"
                        class="c-form__input c-form__input--main @error('password') is-error @enderror"
                    >
                    @error('password')
                        <p class="c-form__error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="c-form__group">
                    <label for="password_confirmation" class="c-form__label">新しいパスワード（確認）</label>
                    <input
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        required
                        autocomplete="new-password"
                        class="c-form__input c-form__input--main"
                    >
                </div>

                <button type="submit" class="c-btn c-btn--main">
                    パスワードを再設定
                </button>
            </form>
        </div>
    </div>
@endsection
