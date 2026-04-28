@extends('layouts.app')

@section('content')
<div class="layout-contact">
    <div class="contact-box">
        <h2 class="section-title">Войдите в свой аккаунт</h2>
        <form class="contact-form" action="{{ route('login') }}" method="POST">
            @csrf
            <input type="email" name="email" placeholder="Email" class="c-input">
            <input type="password" name="password" placeholder="Пароль" class="c-input">

            <div style="display:flex; justify-content:space-between; margin-top:10px; font-size: 0.8rem; opacity:0.7;">
                <label><input type="checkbox" name="remember"> Запомнить меня</label>
                <a href="#" style="color:inherit; text-decoration:none; border-bottom:1px solid rgba(255,255,255,0.3);">Забыли пароль?</a>
            </div>

            <button type="submit" class="c-btn">ВОЙТИ</button>

            <p style="margin-top: 20px; font-size: 0.8rem; opacity: 0.6;">
                Нет аккаунта? <a href="#" style="color:#fff; font-weight:bold;">Регистрация</a>
            </p>
        </form>
    </div>
</div>
@endsection
