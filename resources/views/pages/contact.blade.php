@extends('layouts.app')

@section('content')
<div class="layout-contact">
    <div class="contact-box">
        <h2 class="section-title">Напишите нам</h2>
        <p class="section-desc">Нам очень приятно получать отзывы.</p>
        <form class="contact-form" action="{{ route('contact') }}" method="POST">
            @csrf
            <input type="text" name="name" placeholder="Имя" class="c-input">
            <input type="email" name="email" placeholder="Почта" class="c-input">
            <textarea name="message" placeholder="Ваше сообщение" class="c-input c-textarea"></textarea>
            <button type="submit" class="c-btn">ОТПРАВИТЬ</button>
        </form>
    </div>
</div>
@endsection
