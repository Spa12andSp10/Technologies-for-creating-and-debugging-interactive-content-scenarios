<?php

namespace App\Console\Commands;

use App\Events\BlogPublished;
use App\Models\Blog;
use Illuminate\Console\Command;

class PublishScheduledBlogs extends Command
{
    protected $signature = 'blogs:publish-scheduled';

    protected $description = 'Публикация блога, у которого наступило время публикации';

    public function handle(): int
    {
        $blogs = Blog::query()
            ->where('moderation', 'on_moderation')
            ->whereNotNull('publish_at')
            ->where('publish_at', '<=', now())
            ->get();

        foreach ($blogs as $blog) {
            $blog->update(['moderation' => 'published']);

            BlogPublished::dispatch($blog);
        }

        $this->info("Опубликовано {$blogs->count()}");

        return self::SUCCESS;
    }
}
