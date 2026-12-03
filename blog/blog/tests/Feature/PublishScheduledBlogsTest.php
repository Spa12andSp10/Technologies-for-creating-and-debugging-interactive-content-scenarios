<?php

namespace Tests\Feature;

use App\Models\Blog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublishScheduledBlogsTest extends TestCase
{
    use RefreshDatabase;

    public function test_publishes_blog_when_publish_time_has_come(): void
    {
        $this->travelTo('2026-11-29 12:00:00');

        $blog = Blog::create([
            'title' => 'Блог по времени',
            'moderation' => 'on_moderation',
            'publish_at' => now()->subMinute(),
        ]);

        $this->artisan('blogs:publish-scheduled')
            ->expectsOutputToContain('Опубликовано 1')
            ->assertSuccessful();

        $this->assertDatabaseHas('blogs', [
            'id' => $blog->id,
            'moderation' => 'published',
        ]);
    }

    public function test_keeps_future_and_unmoderated_blogs_unchanged(): void
    {
        $this->travelTo('2026-11-29 12:00:00');

        $future = Blog::create([
            'title' => 'Будущий блог',
            'moderation' => 'on_moderation',
            'publish_at' => now()->addDay(),
        ]);

        $unmoderated = Blog::create([
            'title' => 'Снятый с модерации',
            'moderation' => 'not_in_moderation',
            'publish_at' => now()->subMinute(),
        ]);

        $this->artisan('blogs:publish-scheduled')
            ->expectsOutputToContain('Опубликовано 0')
            ->assertSuccessful();

        $this->assertDatabaseHas('blogs', [
            'id' => $future->id,
            'moderation' => 'on_moderation',
        ]);

        $this->assertDatabaseHas('blogs', [
            'id' => $unmoderated->id,
            'moderation' => 'not_in_moderation',
        ]);
    }
}
