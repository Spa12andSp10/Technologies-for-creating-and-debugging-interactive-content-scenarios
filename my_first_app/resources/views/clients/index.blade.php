
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Клиенты</title>
</head>
<body>
    <h1>Список клиентов</h1>

    <a href="{{ route('clients.create') }}">Создать клиента</a>

    <form method="GET" action="{{ route('clients.index') }}">
        <input type="text" name="search" placeholder="Поиск" value="{{ request('search') }}">
        <input type="text" name="city" placeholder="Город" value="{{ request('city') }}">
        <label>
            <input type="checkbox" name="consented" value="1" {{ request()->boolean('consented') ? 'checked' : '' }}>
            Только с согласием
        </label>
        <button type="submit">Фильтровать</button>
        <a href="{{ route('clients.index') }}">Сбросить</a>
    </form>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <table border="1" cellpadding="6">
        <thead>
            <tr>
                <th>ID</th>
                <th>Имя</th>
                <th>Город</th>
                <th>Согласие</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($clients as $client)
                <tr>
                    <td>{{ $client->id }}</td>
                    <td>{{ $client->name }}</td>
                    <td>{{ $client->city }}</td>
                    <td>{{ $client->consent ? 'Да' : 'Нет' }}</td>
                    <td>
                        <a href="{{ route('clients.show', $client) }}">Просмотр</a>
                        <a href="{{ route('clients.edit', $client) }}">Редактировать</a>

                        <form action="{{ route('clients.destroy', $client) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Удалить клиента?')">Удалить</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Клиентов нет</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
