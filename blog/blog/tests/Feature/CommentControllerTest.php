<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\Comment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentControllerTest extends TestCase
{
    use RefreshDatabase;

    private function publishedBlog(): Blog
    {
        return Blog::create([
            'title' => 'Опубликованный блог',
            'moderation' => 'published',
            'publish_at' => now()->subMinute(),
        ]);
    }

    public function test_home_page_renders_two_comment_buttons_for_published_blog(): void
    {
        $blog = $this->publishedBlog();

        $this->get(route('blogs.index'))
            ->assertOk()
            ->assertSee(route('comments.show', $blog), false)
            ->assertSee('Посмотреть комментарии')
            ->assertSee('Добавить комментарий')
            ->assertSee('comment-modal-'.$blog->id);
    }

    public function test_show_displays_only_approved_comments(): void
    {
        $blog = $this->publishedBlog();

        Comment::create([
            'blog_id' => $blog->id,
            'author_name' => 'Автор один',
            'body' => 'Одобренный комментарий',
            'moderation' => 'published',
        ]);

        Comment::create([
            'blog_id' => $blog->id,
            'author_name' => 'Автор два',
            'body' => 'Комментарий на модерации',
            'moderation' => 'on_moderation',
        ]);

        Comment::create([
            'blog_id' => $blog->id,
            'author_name' => 'Автор три',
            'body' => 'Отклонённый комментарий',
            'moderation' => 'not_in_moderation',
        ]);

        $this->get(route('comments.show', $blog))
            ->assertOk()
            ->assertSee('Одобренный комментарий')
            ->assertDontSee('Комментарий на модерации')
            ->assertDontSee('Отклонённый комментарий');
    }

    public function test_show_returns_404_for_unpublished_blog(): void
    {
        $blog = Blog::create([
            'title' => 'Скрытый блог',
            'moderation' => 'not_in_moderation',
            'publish_at' => now()->subMinute(),
        ]);

        $this->get(route('comments.show', $blog))->assertNotFound();
    }

    public function test_show_escapes_dangerous_comment_content(): void
    {
        $blog = $this->publishedBlog();

        Comment::create([
            'blog_id' => $blog->id,
            'author_name' => '<script>автор</script>',
            'body' => '<script>alert("xss")</script>',
            'moderation' => 'published',
        ]);

        $this->get(route('comments.show', $blog))
            ->assertOk()
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee('<script>', false);
    }

    public function test_store_creates_comment_on_moderation(): void
    {
        $blog = $this->publishedBlog();

        $this->post(route('comments.store', $blog), [
            'author_name' => 'Иван',
            'body' => 'Текст комментария',
        ])
            ->assertRedirect(route('blogs.index'))
            ->assertSessionHas('status', 'Комментарий отправлен на модерацию.');

        $this->assertDatabaseHas('comments', [
            'blog_id' => $blog->id,
            'author_name' => 'Иван',
            'body' => 'Текст комментария',
            'moderation' => 'on_moderation',
        ]);
    }

    public function test_store_ignores_moderation_from_request(): void
    {
        $blog = $this->publishedBlog();

        $this->post(route('comments.store', $blog), [
            'author_name' => 'Иван',
            'body' => 'Текст комментария',
            'moderation' => 'published',
        ])->assertRedirect(route('blogs.index'));

        $this->assertDatabaseHas('comments', [
            'blog_id' => $blog->id,
            'moderation' => 'on_moderation',
        ]);
    }

    public function test_store_requires_name_and_body(): void
    {
        $blog = $this->publishedBlog();

        $this->post(route('comments.store', $blog), [])
            ->assertRedirect(route('blogs.index'))
            ->assertSessionHasErrors([
                'author_name' => 'Укажите имя.',
                'body' => 'Введите текст комментария.',
            ], null, 'comment_'.$blog->id);

        $this->assertDatabaseCount('comments', 0);
    }

    public function test_store_rejects_too_long_name_and_body(): void
    {
        $blog = $this->publishedBlog();

        $this->post(route('comments.store', $blog), [
            'author_name' => str_repeat('а', 81),
            'body' => str_repeat('б', 2001),
        ])
            ->assertRedirect(route('blogs.index'))
            ->assertSessionHasErrors([
                'author_name' => 'Имя не должно превышать 80 символов.',
                'body' => 'Комментарий не должен превышать 2000 символов.',
            ], null, 'comment_'.$blog->id);

        $this->assertDatabaseCount('comments', 0);
    }

    public function test_store_returns_404_for_unpublished_blog(): void
    {
        $blog = Blog::create([
            'title' => 'Неопубликованный блог',
            'moderation' => 'on_moderation',
            'publish_at' => now()->addDay(),
        ]);

        $this->post(route('comments.store', $blog), [
            'author_name' => 'Иван',
            'body' => 'Текст комментария',
        ])->assertNotFound();

        $this->assertDatabaseCount('comments', 0);
    }

    public function test_admin_can_publish_comment(): void
    {
        $blog = $this->publishedBlog();

        $comment = Comment::create([
            'blog_id' => $blog->id,
            'author_name' => 'Иван',
            'body' => 'Комментарий для публикации',
            'moderation' => 'on_moderation',
        ]);

        $this->patch(route('comments.publish', $comment))
            ->assertRedirect(route('comments.admin'))
            ->assertSessionHas('status', 'Комментарий опубликован.');

        $this->assertDatabaseHas('comments', [
            'id' => $comment->id,
            'moderation' => 'published',
        ]);

        $this->get(route('comments.show', $blog))
            ->assertSee('Комментарий для публикации');
    }

    public function test_admin_can_reject_comment(): void
    {
        $blog = $this->publishedBlog();

        $comment = Comment::create([
            'blog_id' => $blog->id,
            'author_name' => 'Иван',
            'body' => 'Комментарий для отклонения',
            'moderation' => 'on_moderation',
        ]);

        $this->patch(route('comments.reject', $comment))
            ->assertRedirect(route('comments.admin'))
            ->assertSessionHas('status', 'Комментарий отклонён.');

        $this->assertDatabaseHas('comments', [
            'id' => $comment->id,
            'moderation' => 'not_in_moderation',
        ]);

        $this->get(route('comments.show', $blog))
            ->assertDontSee('Комментарий для отклонения');
    }

    public function test_admin_can_delete_comment(): void
    {
        $comment = Comment::create([
            'blog_id' => $this->publishedBlog()->id,
            'author_name' => 'Иван',
            'body' => 'Комментарий для удаления',
            'moderation' => 'published',
        ]);

        $this->delete(route('comments.destroy', $comment))
            ->assertRedirect(route('comments.admin'))
            ->assertSessionHas('status', 'Комментарий удалён.');

        $this->assertSoftDeleted('comments', ['id' => $comment->id]);
    }
}
