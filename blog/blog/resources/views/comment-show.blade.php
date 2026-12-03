@extends('blog-layout')

@section('content')
    <main class="container">
        <p><a href="{{ route('blogs.index') }}">← Все блоги</a></p>

        <h1>Комментарии</h1>
        <h2>{{ $blog->title }}</h2>

        @if (session('status'))
            <p class="note">{{ session('status') }}</p>
        @endif

        @forelse ($comments as $comment)
            <article class="comment">
                <p class="meta">
                    <strong>{{ $comment->author_name }}</strong>
                    · {{ $comment->created_at->format('d.m.Y H:i') }}
                </p>
                <p class="comment-body">{{ $comment->body }}</p>
            </article>
        @empty
            <p class="empty">Одобренных комментариев пока нет.</p>
        @endforelse
    </main>
@endsection