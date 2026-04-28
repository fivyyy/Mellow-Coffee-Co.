@extends('layouts.app')

@section('content')
<div class="categories-page">
    <div class="categories-container">
        
        <a href="{{ route('products.seasonal') }}" class="category-card">
            <div class="category-icon">
                <img src="{{ asset('images/sessional.jpg') }}" alt="Сезонное меню">
            </div>
            <h3 class="category-name">Сезонное меню</h3>
            <p class="category-desc">Особенные вкусы по сезону</p>
        </a>

        <a href="{{ route('products.signature') }}" class="category-card">
            <div class="category-icon">
                <img src="{{ asset('images/signature.jpg') }}" alt="Авторские напитки">
            </div>
            <h3 class="category-name">Авторские напитки</h3>
            <p class="category-desc">Уникальные рецепты от нашего бариста</p>
        </a>

        <a href="{{ route('products.classic') }}" class="category-card">
            <div class="category-icon">
                <img src="{{ asset('images/classic.jpg') }}" alt="Классика">
            </div>
            <h3 class="category-name">Классика</h3>
            <p class="category-desc">Проверенные временем напитки</p>
        </a>

    </div>
</div>
@endsection
