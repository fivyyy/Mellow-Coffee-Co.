@extends('layouts.app')

@section('content')
<div class="layout-contact">
    <div class="contact-box">
        <h2 class="section-title">Создать аккаунт</h2>
        
        @if($errors->any())
            <div class="auth-errors">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form class="contact-form" action="{{ route('register.post') }}" method="POST">
            @csrf

            <input type="text" name="name" placeholder="Имя" class="c-input" value="{{ old('name') }}" required>
            <input type="email" name="email" placeholder="Email" class="c-input" value="{{ old('email') }}" required>
            <input type="password" name="password" placeholder="Пароль (минимум 6 символов)" class="c-input" required>
            <input type="password" name="password_confirmation" placeholder="Повторите пароль" class="c-input" required>

            <button type="submit" class="c-btn">ЗАРЕГИСТРИРОВАТЬСЯ</button>

            <p class="register-footer">
                Уже есть аккаунт? <a href="{{ route('login') }}" class="register-link-bold">Войти</a>
            </p>
        </form>
    </div>
</div>
@endsection
