<?php

namespace App\Http\Controllers;

use App\Events\BlogPublished;
use App\Models\Blog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        $blogs = Blog::query()->where('moderation', 'published')->latest()->get();

        return view('blog-home', compact('blogs'));
    }

    public function create(): View
    {
        return view('blog-create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'title' => ['required', 'string', 'max:80'],
            'moderation' => ['required', 'string', 'max:255'],
            'publish_at' => ['required', 'date', 'after:now'],
        ], [
            'title.required' => 'Введите название блога.',
            'title.max' => 'Название блога не должно превышать 80 символов.',
            'moderation.required' => 'Укажите статус модерации.',
            'publish_at.required' => 'Укажите время публикации.',
            'publish_at.date' => 'Введите корректное время публикации.',
            'publish_at.after' => 'Время публикации должно быть в будущем.',
        ]);

        Blog::create($validatedData);

        return to_route('blogs.index')
            ->with('status', 'Блог отправлен на модерацию.');
    }

    public function admin(): View
    {
        $blogs = Blog::query()->latest()->get();

        return view('blog-admin', compact('blogs'));
    }

    public function destroy(Blog $blog): RedirectResponse
    {
        $blog->delete();

        return to_route('blogs.admin')
            ->with('status', 'Блог удалён.');
    }

    public function unmoderate(Blog $blog): RedirectResponse
    {
        $blog->update([
            'moderation' => 'not_in_moderation',
        ]);

        return to_route('blogs.admin')
            ->with('status', 'Блог снят с модерации.');
    }

    public function published(Blog $blog): RedirectResponse
    {
        $blog->update([
            'moderation' => 'published',
        ]);

        if ($blog->wasChanged('moderation')) {
            BlogPublished::dispatch($blog);
        }

        return to_route('blogs.admin')
            ->with('status', 'Блог опубликован.');
    }

    public function edit(Blog $blog): View
    {
        return view('blog-edit', compact('blog'));
    }

    public function update(Request $request, Blog $blog): RedirectResponse
    {
        $validatedData = $request->validate([
            'title' => ['required', 'string', 'max:80'],
        ], [
            'title.required' => 'Введите название блога.',
            'title.max' => 'Название блога не должно превышать 80 символов.',
        ]);
        $blog->update($validatedData);

        return to_route('blogs.admin')
            ->with('status', 'Блог обновлён.');
    }
}
