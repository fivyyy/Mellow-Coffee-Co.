@extends('layouts.app')

@section('content')
<div class="catalog-page">
    <a href="{{ route('products') }}" class="back-link">← Назад к категориям</a>
    
    <h2 class="catalog-title">Классика</h2>
    
    <div class="catalog-grid">
        <div class="item-card red">
            <img src="{{ asset('images/cup.jpg') }}" alt="Раф Малина-кокос" class="item-img">
            <h3 class="item-name">Раф Малина-кокос</h3>
            <p class="item-price">340 ₽</p>
            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="7">
                <button type="submit" class="item-btn">В корзину</button>
            </form>
        </div>

        <div class="item-card red">
            <img src="{{ asset('images/cup.jpg') }}" alt="Латте Банановое" class="item-img">
            <h3 class="item-name">Латте Банановое мороженое</h3>
            <p class="item-price">360 ₽</p>
            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="8">
                <button type="submit" class="item-btn">В корзину</button>
            </form>
        </div>

        <div class="item-card red">
            <img src="{{ asset('images/cup.jpg') }}" alt="Раф Птичье Молоко" class="item-img">
            <h3 class="item-name">Раф Птичье Молоко</h3>
            <p class="item-price">350 ₽</p>
            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="9">
                <button type="submit" class="item-btn">В корзину</button>
            </form>
        </div>

        <div class="item-card red">
            <img src="{{ asset('images/cup.jpg') }}" alt="Раф Фисташковый тарт" class="item-img">
            <h3 class="item-name">Раф Фисташковый тарт</h3>
            <p class="item-price">370 ₽</p>
            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="10">
                <button type="submit" class="item-btn">В корзину</button>
            </form>
        </div>
    </div>
</div>
@endsection
