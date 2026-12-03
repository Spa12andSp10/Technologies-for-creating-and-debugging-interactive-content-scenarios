@extends('blog-layout')

@section('content')
    <main class="container">
    @if (session('status'))
        <p class="note">{{ session('status') }}</p>
    @endif
        <h1>Админка</h1>

        @forelse ($blogs as $blog)
            <article class="admin-row">
                <div>
                    <h2>{{ $blog->title }}</h2>
                    <p class="meta">
                        {{ $blog->moderation }} · {{ $blog->created_at->format('d.m.Y') }}
                    </p>
                </div>

                <div class="actions">
                    <a class="button" href="{{ route('blogs.edit', $blog) }}">Редактировать</a>
                    <form action="{{ route('blogs.published', $blog) }}" method="post">
                        @csrf
                        @method('PATCH')
                        <button class="button" type="submit">Опубликовать</button>
                    </form>
                    <form action="{{ route('blogs.unmoderate', $blog) }}" method="post">
                        @csrf
                        @method('PATCH')
                        <button class="button" type="submit">Снять с модерации</button>
                    </form>
                    <form action="{{ route('blogs.destroy', $blog) }}" method="post">
                        @csrf
                        @method('DELETE')
                        <button class="button" type="submit">Удалить</button>
                    </form>
                </div>
            </article>
        @empty
            <p class="empty">Блогов пока нет.</p>
        @endforelse
    </main>
@endsection