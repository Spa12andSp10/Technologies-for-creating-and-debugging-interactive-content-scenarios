@extends('blog-layout')

@section('content')
    <main class="container">
        <h1>Блоги</h1>
        <a class="button" href="{{ route('blogs.create') }}">Создать блог</a>

        @if (session('status'))
            <p class="note">{{ session('status') }}</p>
        @endif

        @forelse ($blogs as $blog)
            <article class="blog-item">
                <h2>{{ $blog->title }}</h2>
                <p class="meta">
                    {{ $blog->moderation }} · {{ $blog->created_at->format('d.m.Y') }}
                </p>

                <div class="actions">
                    <a class="button" href="{{ route('comments.show', $blog) }}">
                        Посмотреть комментарии
                    </a>
                    <button
                        class="button"
                        type="button"
                        data-modal-open="comment-modal-{{ $blog->id }}"
                    >
                        Добавить комментарий
                    </button>
                </div>

                <dialog class="modal" id="comment-modal-{{ $blog->id }}">
                    <form action="{{ route('comments.store', $blog) }}" method="post">
                        @csrf

                        <h3>Комментарий к «{{ $blog->title }}»</h3>

                        <label for="author_name-{{ $blog->id }}">Имя</label>
                        <input
                            id="author_name-{{ $blog->id }}"
                            name="author_name"
                            type="text"
                            value="{{ old('author_name') }}"
                            maxlength="80"
                            required
                        >
                        @error('author_name', 'comment_'.$blog->id)
                            <p class="note error">{{ $message }}</p>
                        @enderror

                        <label for="body-{{ $blog->id }}">Комментарий</label>
                        <textarea
                            id="body-{{ $blog->id }}"
                            name="body"
                            rows="4"
                            maxlength="2000"
                            required
                        >{{ old('body') }}</textarea>
                        @error('body', 'comment_'.$blog->id)
                            <p class="note error">{{ $message }}</p>
                        @enderror

                        <div class="actions">
                            <button class="button" type="submit">Отправить</button>
                            <button class="button" type="button" data-modal-close>Отмена</button>
                        </div>
                    </form>
                </dialog>
            </article>
        @empty
            <p class="empty">Блогов пока нет.</p>
        @endforelse
    </main>

    <script>
        document.addEventListener('click', function (event) {
            const openButton = event.target.closest('[data-modal-open]');

            if (openButton) {
                const modal = document.getElementById(openButton.dataset.modalOpen);

                if (modal) {
                    modal.showModal();
                }
            }

            const closeButton = event.target.closest('[data-modal-close]');

            if (closeButton) {
                closeButton.closest('dialog').close();
            }
        });
    </script>
@endsection