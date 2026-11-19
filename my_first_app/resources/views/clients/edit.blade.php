<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактирование клиента</title>
</head>
<body>
    <h1>Редактирование клиента</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('clients.update', $client) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="name">Имя</label>
            <input type="text" id="name" name="name" value="{{ old('name', $client->name) }}">
        </div>

        <div>
            <label for="city">Город</label>
            <input type="text" id="city" name="city" value="{{ old('city', $client->city) }}">
        </div>

        <div>
            <label>
                <input type="checkbox" name="consent" value="1" {{ old('consent', $client->consent) ? 'checked' : '' }}>
                Согласие
            </label>
        </div>

        <div>
            <p>Теги</p>
            @php
                $selectedTagIds = old('tag_ids', $client->tags->pluck('id')->all());
            @endphp
            @foreach ($tags as $tag)
                <label>
                    <input
                        type="checkbox"
                        name="tag_ids[]"
                        value="{{ $tag->id }}"
                        {{ in_array($tag->id, $selectedTagIds) ? 'checked' : '' }}
                    >
                    {{ $tag->name }}
                </label><br>
            @endforeach
        </div>

        <button type="submit">Обновить</button>
    </form>

    <p><a href="{{ route('clients.index') }}">Назад к списку</a></p>
</body>
</html>
