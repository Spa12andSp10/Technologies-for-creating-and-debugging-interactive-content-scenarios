<?php

namespace App\Listeners;

use App\Events\CommentSubmitted;
use Illuminate\Support\Facades\Log;

class LogCommentSubmitted
{
    public function handle(CommentSubmitted $event): void
    {
        Log::info('Новый комментарий отправлен на модерацию', ['comment_id' => $event->comment->id,
            'blog_ig' => $event->comment->blog_id, 'author_name' => $event->comment->author_name]);
    }
}
