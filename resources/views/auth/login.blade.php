@extends('layouts.app')

@section('content')
<div class="layout-contact">
    <div class="contact-box">
        <h2 class="section-title">Вход</h2>
        
        @if($errors->any())
            <div class="auth-errors">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form class="contact-form" action="{{ route('login.post') }}" method="POST">
            @csrf
            <input type="email" name="email" placeholder="Email" class="c-input" value="{{ old('email') }}" required>
            <input type="password" name="password" placeholder="Пароль" class="c-input" required>
            
            <div class="register-agree">
                <label>
                    <input type="checkbox" name="remember">
                    Запомнить меня
                </label>
            </div>

            <button type="submit" class="c-btn">ВОЙТИ</button>

            <p class="register-footer">
                Нет аккаунта? <a href="{{ route('register') }}" class="register-link-bold">Зарегистрироваться</a>
            </p>
        </form>
    </div>
</div>
@endsection
