<?php

namespace App\Listeners;

use App\Events\CommentModerated;
use Illuminate\Support\Facades\Log;

class LogCommentModerated
{
    public function handle(CommentModerated $event): void
    {
        Log::info('Статус комментария изменен', ['comment_id' => $event->comment->id,
            'moderation' => $event->status]);
    }
}
