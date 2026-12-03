@extends('blog-layout')

@section('content')
    <main class="container">
        <h1>Редактировать блог</h1>

        <form action="{{ route('blogs.update', $blog) }}" method="post">
            @csrf
            @method('PUT')

            <label for="title">Название</label>
            <input
                id="title"
                name="title"
                type="text"
                value="{{ old('title', $blog->title) }}"
                required
            >

            @error('title')
                <p class="note error">{{ $message }}</p>
            @enderror

            <button class="button" type="submit">Обновить</button>
        </form>
    </main>
@endsection