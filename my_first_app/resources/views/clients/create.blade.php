<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Создание клиента</title>
</head>
<body>
    <h1>Создание клиента</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('clients.store') }}" method="POST">
        @csrf

        <div>
            <label for="name">Имя</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}">
        </div>

        <div>
            <label for="city">Город</label>
            <input type="text" id="city" name="city" value="{{ old('city') }}">
        </div>

        <div>
            <label>
                <input type="checkbox" name="consent" value="1" {{ old('consent') ? 'checked' : '' }}>
                Согласие
            </label>
        </div>

        <div>
            <p>Теги</p>
            @foreach ($tags as $tag)
                <label>
                    <input
                        type="checkbox"
                        name="tag_ids[]"
                        value="{{ $tag->id }}"
                        {{ in_array($tag->id, old('tag_ids', [])) ? 'checked' : '' }}
                    >
                    {{ $tag->name }}
                </label><br>
            @endforeach
        </div>

        <button type="submit">Сохранить</button>
    </form>

    <p><a href="{{ route('clients.index') }}">Назад к списку</a></p>
</body>
</html>
