@extends('layouts.app')

@section('content')
<div class="layout-cart">

    @if(session('success'))
        <div class="cart-alert-success">{{ session('success') }}</div>
    @endif

    @if($cartItems->isEmpty())
        <div class="cart-empty">
            <div class="cart-empty-icon">🛒</div>
            <p class="cart-empty-text">Ваша корзина пуста</p>
            <a href="{{ route('products') }}" class="cart-empty-btn">Перейти к товарам</a>
        </div>
    @else
        <div class="cart-wrapper">
            <div class="cart-main">
                <div class="cart-items-list">
                    @foreach($cartItems as $item)
                    <div class="cart-product-card">
                        <div class="cart-product-left">
                            <div class="cart-product-name">{{ $item->product->name }}</div>
                            <div class="cart-product-desc">{{ $item->product->description }}</div>
                            <div class="cart-product-price-mobile">{{ number_format($item->product->price, 0, '.', ' ') }} ₽</div>
                        </div>
                        
                        <div class="cart-product-right">
                            <div class="cart-quantity-controls">
                                <a href="{{ route('cart.decrease', $item->id) }}" class="cart-qty-btn">−</a>
                                <span class="cart-qty-display">{{ $item->quantity }}</span>
                                <a href="{{ route('cart.increase', $item->id) }}" class="cart-qty-btn">+</a>
                            </div>
                            
                            <div class="cart-product-total">
                                {{ number_format($item->product->price * $item->quantity, 0, '.', ' ') }} ₽
                            </div>
                            
                            <a href="{{ route('cart.remove', $item->id) }}" class="cart-delete-btn" title="Удалить">
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M15 5L5 15M5 5L15 15" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="cart-sidebar">
                <div class="cart-summary-card">
                    <h3 class="cart-summary-title">Итого</h3>
                    
                    <div class="cart-summary-row">
                        <span>Товары ({{ $cartItems->sum('quantity') }})</span>
                        <span>{{ number_format($total, 0, '.', ' ') }} ₽</span>
                    </div>
                    
                    <div class="cart-summary-total">
                        <span>К оплате:</span>
                        <span class="cart-total-amount">{{ number_format($total, 0, '.', ' ') }} ₽</span>
                    </div>
                    
                    <button class="cart-checkout-btn">ОФОРМИТЬ ЗАКАЗ</button>
                    
                    <form action="{{ route('cart.clear') }}" method="POST" class="cart-clear-form">
                        @csrf
                        <button type="submit" class="cart-clear-link">Очистить корзину</button>
                    </form>
                </div>
            </div>
        </div>
    @endif

</div>
@endsection
