<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Товары | Админ-панель</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <div class="admin-logo">ADMIN PANEL</div>
            <nav class="admin-nav">
                <a href="{{ route('admin.dashboard') }}" class="admin-nav-link">Статистика</a>
                <a href="{{ route('admin.products') }}" class="admin-nav-link active">Товары</a>
                <a href="{{ route('admin.users') }}" class="admin-nav-link">Пользователи</a>
                <a href="{{ route('shop') }}" class="admin-nav-link">На сайт</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="admin-nav-link logout-btn">Выход</button>
                </form>
            </nav>
        </aside>

        <main class="admin-main">
            <div class="admin-header">
                <h1 class="admin-title">Товары</h1>
                <a href="{{ route('admin.product.create') }}" class="admin-btn">+ Добавить товар</a>
            </div>

            @if(session('success'))
                <div class="admin-alert">{{ session('success') }}</div>
            @endif

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Название</th>
                        <th>Описание</th>
                        <th>Цена</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ Str::limit($product->description, 50) }}</td>
                        <td>{{ $product->price }} ₽</td>
                        <td>
                            <a href="{{ route('admin.product.edit', $product->id) }}" class="admin-btn-small">Редактировать</a>
                            <form action="{{ route('admin.product.delete', $product->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="admin-btn-small admin-btn-danger" onclick="return confirm('Удалить товар?')">Удалить</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>
