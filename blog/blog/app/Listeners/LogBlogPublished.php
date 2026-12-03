<?php

namespace App\Listeners;

use App\Events\BlogPublished;
use Illuminate\Support\Facades\Log;

class LogBlogPublished
{
    /**
     * Handle the event.
     */
    public function handle(BlogPublished $event): void
    {
        Log::info('Блог опубликован', ['blog_id' => $event->blog->id,
            'title' => $event->blog->title]);
    }
}
