@extends('layouts.app')

@section('content')
<div class="layout-contact">
    <div class="contact-box">
        <h2 class="section-title">Создать аккаунт</h2>
        <form class="contact-form" action="{{ route('register') }}" method="POST">
            @csrf

            <input type="text" name="name" placeholder="Имя" class="c-input">
            <input type="email" name="email" placeholder="Email" class="c-input">
            <input type="password" name="password" placeholder="Пароль" class="c-input">
            <input type="password" name="password_confirmation" placeholder="Повторите пароль" class="c-input">

            <div class="register-agree">
                <label>
                    <input type="checkbox" name="agree">
                    Я согласен с <a href="#" class="register-link" style="color:inherit; border-bottom: 1px solid rgba(255,255,255,0.4);">условиями использования</a>
                </label>
            </div>

            <button type="submit" class="c-btn">ЗАРЕГИСТРИРОВАТЬСЯ</button>

            <p class="register-footer">
                Уже есть аккаунт? <a href="{{ route('login') }}" class="register-link-bold" style="color:inherit; opacity:1; font-weight:bold;">Войти</a>
            </p>
        </form>
    </div>
</div>
@endsection
