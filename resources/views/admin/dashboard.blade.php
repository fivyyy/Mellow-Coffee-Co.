<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель | MELLOW COFFEE</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <div class="admin-logo">ADMIN PANEL</div>
            <nav class="admin-nav">
                <a href="{{ route('admin.dashboard') }}" class="admin-nav-link active">Статистика</a>
                <a href="{{ route('admin.products') }}" class="admin-nav-link">Товары</a>
                <a href="{{ route('admin.users') }}" class="admin-nav-link">Пользователи</a>
                <a href="{{ route('shop') }}" class="admin-nav-link">На сайт</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="admin-nav-link logout-btn">Выход</button>
                </form>
            </nav>
        </aside>

        <main class="admin-main">
            <h1 class="admin-title">Статистика</h1>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number">{{ $stats['users'] }}</div>
                    <div class="stat-label">Пользователей</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">{{ $stats['products'] }}</div>
                    <div class="stat-label">Товаров</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">{{ $stats['orders'] }}</div>
                    <div class="stat-label">Корзин</div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
