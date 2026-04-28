@extends('layouts.app')

@section('content')
<div class="catalog-page">
    <a href="{{ route('products') }}" class="back-link">← Назад к категориям</a>
    
    <h2 class="catalog-title">Авторские напитки</h2>
    
    <div class="catalog-grid">
        <div class="item-card dark">
            <img src="{{ asset('images/cup.jpg') }}" alt="Чай малина игра" class="item-img">
            <h3 class="item-name">Чай малина игра</h3>
            <p class="item-price">290 ₽</p>
            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="4">
                <button type="submit" class="item-btn">В корзину</button>
            </form>
        </div>

        <div class="item-card dark">
            <img src="{{ asset('images/cup.jpg') }}" alt="Чай облепиха" class="item-img">
            <h3 class="item-name">Чай облепиха лимон мед</h3>
            <p class="item-price">310 ₽</p>
            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="5">
                <button type="submit" class="item-btn">В корзину</button>
            </form>
        </div>

        <div class="item-card dark">
            <img src="{{ asset('images/cup.jpg') }}" alt="Фруктовый взвар" class="item-img">
            <h3 class="item-name">Фруктовый взвар</h3>
            <p class="item-price">300 ₽</p>
            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="6">
                <button type="submit" class="item-btn">В корзину</button>
            </form>
        </div>
    </div>
</div>
@endsection
