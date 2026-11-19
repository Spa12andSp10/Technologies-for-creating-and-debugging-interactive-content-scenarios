<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Просмотр клиента</title>
</head>
<body>
    <h1>Клиент: {{ $client->name }}</h1>

    <p><strong>ID:</strong> {{ $client->id }}</p>
    <p><strong>Город:</strong> {{ $client->city }}</p>
    <p><strong>Согласие:</strong> {{ $client->consent ? 'Да' : 'Нет' }}</p>
    <p><strong>Создан:</strong> {{ $client->created_at }}</p>

    <h2>Заказы (HasMany)</h2>
    <ul>
        @forelse ($client->orders as $order)
            <li>
                #{{ $order->number }} — {{ $order->total }}
                (клиент: {{ $order->client->name }})

                <h3>Комментарии заказа (MorphMany)</h3>
                <ul>
                    @forelse ($order->comments as $comment)
                        <li>{{ $comment->body }}</li>
                    @empty
                        <li>Комментариев нет</li>
                    @endforelse
                </ul>

                <form action="{{ route('orders.comments.store', $order) }}" method="POST">
                    @csrf
                    <input type="text" name="body" placeholder="Комментарий к заказу">
                    <button type="submit">Добавить комментарий</button>
                </form>

                <h3>Метки заказа (MorphToMany)</h3>
                <ul>
                    @forelse ($order->labels as $label)
                        <li>{{ $label->name }}</li>
                    @empty
                        <li>Меток нет</li>
                    @endforelse
                </ul>

                @foreach ($labels as $label)
                    <form action="{{ route('orders.labels.attach', [$order, $label]) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit">Добавить метку "{{ $label->name }}"</button>
                    </form>
                @endforeach
            </li>
        @empty
            <li>Заказов нет</li>
        @endforelse
    </ul>

    <h3>Добавить заказ</h3>
    <form action="{{ route('clients.orders.store', $client) }}" method="POST">
        @csrf
        <div>
            <label for="number">Номер</label>
            <input type="text" id="number" name="number">
        </div>
        <div>
            <label for="total">Сумма</label>
            <input type="number" step="0.01" id="total" name="total">
        </div>
        <button type="submit">Создать заказ</button>
    </form>

    <h2>Теги (BelongsToMany)</h2>
    <ul>
        @forelse ($client->tags as $tag)
            <li>{{ $tag->name }}</li>
        @empty
            <li>Тегов нет</li>
        @endforelse
    </ul>

    <h2>Комментарии клиента (MorphMany)</h2>
    <ul>
        @forelse ($client->comments as $comment)
            <li>{{ $comment->body }} (тип: {{ class_basename($comment->commentable_type) }})</li>
        @empty
            <li>Комментариев нет</li>
        @endforelse
    </ul>

    <form action="{{ route('clients.comments.store', $client) }}" method="POST">
        @csrf
        <input type="text" name="body" placeholder="Комментарий к клиенту">
        <button type="submit">Добавить комментарий</button>
    </form>

    <h2>Метки клиента (MorphToMany)</h2>
    <ul>
        @forelse ($client->labels as $label)
            <li>{{ $label->name }}</li>
        @empty
            <li>Меток нет</li>
        @endforelse
    </ul>

    @foreach ($labels as $label)
        <form action="{{ route('clients.labels.attach', [$client, $label]) }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit">Добавить метку "{{ $label->name }}"</button>
        </form>
    @endforeach

    <p>
        <a href="{{ route('clients.edit', $client) }}">Редактировать</a> |
        <a href="{{ route('clients.index') }}">Назад к списку</a>
    </p>
</body>
</html>
