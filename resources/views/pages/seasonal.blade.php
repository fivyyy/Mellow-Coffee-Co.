@extends('layouts.app')

@section('content')
<div class="catalog-page">
    <a href="{{ route('products') }}" class="back-link">← Назад к категориям</a>
    
    <h2 class="catalog-title">Сезонное меню</h2>
    
    <div class="catalog-grid">
        <div class="item-card blue">
            <img src="{{ asset('images/cup.jpg') }}" alt="Капучино клюквенный медок" class="item-img">
            <h3 class="item-name">Капучино клюквенный медок</h3>
            <p class="item-price">350 ₽</p>
            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="1">
                <button type="submit" class="item-btn">В корзину</button>
            </form>
        </div>

        <div class="item-card blue">
            <img src="{{ asset('images/cup.jpg') }}" alt="Раф трубочка" class="item-img">
            <h3 class="item-name">Раф трубочка с вареной сгущенкой</h3>
            <p class="item-price">320 ₽</p>
            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="2">
                <button type="submit" class="item-btn">В корзину</button>
            </form>
        </div>

        <div class="item-card blue">
            <img src="{{ asset('images/cup.jpg') }}" alt="Чай смородинка" class="item-img">
            <h3 class="item-name">Чай смородинка</h3>
            <p class="item-price">280 ₽</p>
            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="3">
                <button type="submit" class="item-btn">В корзину</button>
            </form>
        </div>
    </div>
</div>
@endsection
