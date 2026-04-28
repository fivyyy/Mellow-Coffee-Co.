<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактировать товар | Админ-панель</title>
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
            <h1 class="admin-title">Редактировать товар</h1>

            @if($errors->any())
                <div class="admin-alert-error">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('admin.product.update', $product->id) }}" method="POST" class="admin-form">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label>Название</label>
                    <input type="text" name="name" class="form-input" value="{{ old('name', $product->name) }}" required>
                </div>

                <div class="form-group">
                    <label>Описание</label>
                    <textarea name="description" class="form-textarea">{{ old('description', $product->description) }}</textarea>
                </div>

                <div class="form-group">
                    <label>Цена (₽)</label>
                    <input type="number" name="price" class="form-input" value="{{ old('price', $product->price) }}" step="0.01" required>
                </div>

                <div class="form-group">
                    <label>Изображение</label>
                    <input type="text" name="image" class="form-input" value="{{ old('image', $product->image) }}">
                </div>

                <div class="form-actions">
                    <button type="submit" class="admin-btn">Сохранить</button>
                    <a href="{{ route('admin.products') }}" class="admin-btn-secondary">Отмена</a>
                </div>
            </form>
        </main>
    </div>
</body>
</html>
