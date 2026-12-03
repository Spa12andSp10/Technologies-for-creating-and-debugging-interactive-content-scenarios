<?php

namespace App\Http\Controllers;

use App\Events\CommentModerated;
use App\Events\CommentSubmitted;
use App\Models\Blog;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class CommentController extends Controller
{
    public function show(Blog $blog): View
    {
        abort_unless($blog->moderation === 'published', 404);

        $comments = $blog->approvedComments()->latest()->get();

        return view('comment-show', compact('blog', 'comments'));
    }

    public function store(Request $request, Blog $blog): RedirectResponse
    {
        abort_unless($blog->moderation === 'published', 404);

        $validator = Validator::make($request->all(), [
            'author_name' => ['required', 'string', 'max:80'],
            'body' => ['required', 'string', 'max:2000'],
        ], [
            'author_name.required' => 'Укажите имя.',
            'author_name.max' => 'Имя не должно превышать 80 символов.',
            'body.required' => 'Введите текст комментария.',
            'body.max' => 'Комментарий не должен превышать 2000 символов.',
        ]);

        if ($validator->fails()) {
            return to_route('blogs.index')
                ->withErrors($validator, 'comment_'.$blog->id)
                ->withInput();
        }

        $validatedData = $validator->validated();

        $comment = $blog->comments()->create([
            'author_name' => $validatedData['author_name'],
            'body' => $validatedData['body'],
            'moderation' => 'on_moderation',
        ]);

        CommentSubmitted::dispatch($comment);

        return to_route('blogs.index')
            ->with('status', 'Комментарий отправлен на модерацию.');
    }

    public function admin(): View
    {
        $comments = Comment::query()
            ->with('blog:id,title')
            ->latest()
            ->get();

        return view('comment-admin', compact('comments'));
    }

    public function publish(Comment $comment): RedirectResponse
    {
        $comment->update(['moderation' => 'published']);

        if ($comment->wasChanged('moderation')) {
            CommentModerated::dispatch($comment, 'published');
        }

        return to_route('comments.admin')
            ->with('status', 'Комментарий опубликован.');
    }

    public function reject(Comment $comment): RedirectResponse
    {
        $comment->update(['moderation' => 'not_in_moderation']);

        if ($comment->wasChanged('moderation')) {
            CommentModerated::dispatch($comment, 'not_in_moderation');
        }

        return to_route('comments.admin')
            ->with('status', 'Комментарий отклонён.');
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        $comment->delete();

        return to_route('comments.admin')
            ->with('status', 'Комментарий удалён.');
    }
}
