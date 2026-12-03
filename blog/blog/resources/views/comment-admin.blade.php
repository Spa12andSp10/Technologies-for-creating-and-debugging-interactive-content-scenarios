@extends('blog-layout')

@section('content')
    <main class="container">
        @if (session('status'))
            <p class="note">{{ session('status') }}</p>
        @endif

        <h1>Комментарии</h1>

        @forelse ($comments as $comment)
            <article class="admin-row">
                <div>
                    <h2>{{ $comment->blog?->title ?? '—' }}</h2>
                    <p class="meta">
                        {{ $comment->author_name }}
                        · {{ $comment->moderation }}
                        · {{ $comment->created_at->format('d.m.Y') }}
                    </p>
                    <p class="comment-body">{{ $comment->body }}</p>
                </div>

                <div class="actions">
                    <form action="{{ route('comments.publish', $comment) }}" method="post">
                        @csrf
                        @method('PATCH')
                        <button class="button" type="submit">Опубликовать</button>
                    </form>

                    <form action="{{ route('comments.reject', $comment) }}" method="post">
                        @csrf
                        @method('PATCH')
                        <button class="button" type="submit">Отклонить</button>
                    </form>

                    <form action="{{ route('comments.destroy', $comment) }}" method="post">
                        @csrf
                        @method('DELETE')
                        <button class="button" type="submit">Удалить</button>
                    </form>
                </div>
            </article>
        @empty
            <p class="empty">Комментариев пока нет.</p>
        @endforelse
    </main>
@endsection