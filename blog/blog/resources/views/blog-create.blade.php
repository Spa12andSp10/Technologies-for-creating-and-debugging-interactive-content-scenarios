@extends('blog-layout')

@section('content')
    <main class="container">
        <h1>Создать блог</h1>

        <form action="{{ route('blogs.store') }}" method="post">
            @csrf
            <label for="title">Название</label>
            <input id="title" name="title" type="text" value="{{ old('title') }}" required>

            @error('title')
                <p class="note error">{{ $message }}</p>
            @enderror

            <label for="publish_at">Время публикации</label>
            <input
                id="publish_at"
                name="publish_at"
                type="datetime-local"
                value="{{ old('publish_at') }}"
                required
            >

            @error('publish_at')
                <p class="note error">{{ $message }}</p>
            @enderror

            <input type="hidden" name="moderation" value="on_moderation">

            <button class="button" type="submit">Создать</button>
        </form>

    </main>
@endsection
