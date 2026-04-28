<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MELLOW COFFEE Co.</title>
    <link rel="stylesheet" href="{{ asset('css/style.css?v=2') }}">
</head>
<body class="{{ isset($isDarkMode) && $isDarkMode ? 'dark-mode' : '' }}">

    <header>
        <div class="brand-mini">[ 201° ]</div>
        <ul class="nav-links">
            @if(isset($menuItems))
                @foreach ($menuItems as $key => $label)
                    <li class="{{ isset($page) && $page === $key ? 'active' : '' }}">
                        <a href="{{ route($key) }}">{{ $label }}</a>
                    </li>
                @endforeach
            @endif
        </ul>
        <div class="user-actions">
            @auth
                <span class="user-greeting">Привет, {{ Auth::user()->name }}!</span>
                @if(Auth::user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}">АДМИНКА</a>
                @endif
                <a href="{{ route('cart') }}" class="{{ isset($page) && $page === 'cart' ? 'active-link' : '' }}">КОРЗИНА</a>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="logout-link">ВЫХОД</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="{{ isset($page) && $page === 'login' ? 'active-link' : '' }}">ВХОД</a>
                <a href="{{ route('register') }}" class="{{ isset($page) && $page === 'register' ? 'active-link' : '' }}">РЕГИСТРАЦИЯ</a>
                <a href="{{ route('cart') }}" class="{{ isset($page) && $page === 'cart' ? 'active-link' : '' }}">КОРЗИНА</a>
            @endauth
        </div>
    </header>

    <div class="big-title-container">
        <h1 class="big-title">{!! $pageTitle ?? 'MELLOW COFFEE Co.' !!}</h1>
    </div>

    <main class="main-content">
        @yield('content')
    </main>

    @if (isset($page) && !in_array($page, ['login', 'register', 'cart']))
        <div class="navigation-bar">
            <span>(0{{ $currentIndex + 1 }})</span>
            <div class="nav-arrows">
                <a href="{{ route($prevPage) }}">&larr;</a>
                <a href="{{ route($nextPage) }}">&rarr;</a>
            </div>
        </div>
    @endif

</body>
</html>
