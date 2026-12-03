<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Блоги</title>
    <style>
        {!! file_get_contents(resource_path('css/blogs.css')) !!}
    </style>
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <strong>Блоги</strong>
            <nav aria-label="Навигация">
                <a href="{{ route('blogs.index') }}">Все блоги</a>
                <a href="{{ route('blogs.create') }}">Создать</a>
                <a href="{{ route('blogs.admin') }}">Админка</a>
                <a href="{{ route('comments.admin') }}">Комментарии</a>
            </nav>
        </div>
    </header>

    @yield('content')
</body>
</html>
