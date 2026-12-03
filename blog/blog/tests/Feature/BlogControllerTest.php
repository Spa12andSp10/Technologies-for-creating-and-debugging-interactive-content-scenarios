<?php

namespace Tests\Feature;

use App\Models\Blog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_renders_empty_blog_list(): void
    {
        $response = $this->get(route('blogs.index'));

        $response->assertOk()
            ->assertSee('Блогов пока нет.');
    }

    public function test_index_does_not_show_unmoderated_blog(): void
    {
        Blog::create([
            'title' => 'Скрытый блог',
            'moderation' => 'not_in_moderation',
        ]);

        $this->get(route('blogs.index'))
            ->assertOk()
            ->assertDontSee('Скрытый блог');
    }

    public function test_create_renders_blog_form(): void
    {
        $response = $this->get(route('blogs.create'));

        $response->assertOk()
            ->assertSee('Создать блог')
            ->assertSee('name="title"', false)
            ->assertSee('name="publish_at"', false);
    }

    public function test_admin_renders_management_buttons(): void
    {
        Blog::create([
            'title' => 'Блог для админки',
            'moderation' => 'on_moderation',
        ]);

        $response = $this->get(route('blogs.admin'));

        $response->assertOk()
            ->assertSee('Редактировать')
            ->assertSee('Снять с модерации')
            ->assertSee('Удалить');
    }

    public function test_store_rejects_empty_title(): void
    {
        $response = $this->from(route('blogs.create'))
            ->post(route('blogs.store'), [
                'title' => '',
                'moderation' => 'on_moderation',
                'publish_at' => now()->addDay()->format('Y-m-d\TH:i'),
            ]);

        $response->assertRedirect(route('blogs.create'))
            ->assertSessionHasErrors(['title' => 'Введите название блога.']);
    }

    public function test_store_rejects_too_long_title(): void
    {
        $response = $this->from(route('blogs.create'))
            ->post(route('blogs.store'), [
                'title' => str_repeat('а', 81),
                'moderation' => 'on_moderation',
                'publish_at' => now()->addDay()->format('Y-m-d\TH:i'),
            ]);

        $response->assertRedirect(route('blogs.create'))
            ->assertSessionHasErrors([
                'title' => 'Название блога не должно превышать 80 символов.',
            ]);
    }

    public function test_store_saves_blog_and_redirects_to_index(): void
    {
        $this->travelTo('2026-11-29 12:00:00');

        $response = $this->post(route('blogs.store'), [
            'title' => 'Мой блог',
            'moderation' => 'on_moderation',
            'publish_at' => '2026-11-30 14:30',
        ]);

        $response->assertRedirect(route('blogs.index'))
            ->assertSessionHas('status', 'Блог отправлен на модерацию.');

        $this->assertDatabaseHas('blogs', [
            'title' => 'Мой блог',
            'moderation' => 'on_moderation',
            'publish_at' => '2026-11-30 14:30:00',
        ]);
    }

    public function test_store_requires_publish_time(): void
    {
        $response = $this->from(route('blogs.create'))
            ->post(route('blogs.store'), [
                'title' => 'Блог без времени',
                'moderation' => 'on_moderation',
            ]);

        $response->assertRedirect(route('blogs.create'))
            ->assertSessionHasErrors(['publish_at' => 'Укажите время публикации.']);
    }

    public function test_store_rejects_past_publish_time(): void
    {
        $this->travelTo('2026-11-29 12:00:00');

        $response = $this->from(route('blogs.create'))
            ->post(route('blogs.store'), [
                'title' => 'Блог с прошедшим временем',
                'moderation' => 'on_moderation',
                'publish_at' => '2026-11-29 11:59',
            ]);

        $response->assertRedirect(route('blogs.create'))
            ->assertSessionHasErrors(['publish_at' => 'Время публикации должно быть в будущем.']);
    }

    public function test_unmoderate_sets_status_and_hides_blog_from_index(): void
    {
        $blog = Blog::create([
            'title' => 'Скрываемый блог',
            'moderation' => 'on_moderation',
        ]);

        $response = $this->patch(route('blogs.unmoderate', $blog));

        $response->assertRedirect(route('blogs.admin'))
            ->assertSessionHas('status', 'Блог снят с модерации.');

        $this->assertDatabaseHas('blogs', [
            'id' => $blog->id,
            'moderation' => 'not_in_moderation',
        ]);

        $this->get(route('blogs.index'))
            ->assertOk()
            ->assertDontSee('Скрываемый блог');
    }

    public function test_published_sets_status_and_shows_blog_on_index(): void
    {
        $blog = Blog::create([
            'title' => 'Публикуемый блог',
            'moderation' => 'on_moderation',
        ]);

        $response = $this->patch(route('blogs.published', $blog));

        $response->assertRedirect(route('blogs.admin'))
            ->assertSessionHas('status', 'Блог опубликован.');

        $this->assertDatabaseHas('blogs', [
            'id' => $blog->id,
            'moderation' => 'published',
        ]);

        $this->get(route('blogs.index'))
            ->assertOk()
            ->assertSee('Публикуемый блог');
    }

    public function test_edit_renders_form_without_moderation_field(): void
    {
        $blog = Blog::create([
            'title' => 'Редактируемый блог',
            'moderation' => 'on_moderation',
        ]);

        $response = $this->get(route('blogs.edit', $blog));

        $response->assertOk()
            ->assertSee('Редактируемый блог')
            ->assertDontSee('name="moderation"', false);
    }

    public function test_update_changes_only_title_and_redirects_to_admin(): void
    {
        $blog = Blog::create([
            'title' => 'Старый заголовок',
            'moderation' => 'on_moderation',
        ]);

        $response = $this->put(route('blogs.update', $blog), [
            'title' => 'Новый заголовок',
        ]);

        $response->assertRedirect(route('blogs.admin'))
            ->assertSessionHas('status', 'Блог обновлён.');

        $this->assertDatabaseHas('blogs', [
            'id' => $blog->id,
            'title' => 'Новый заголовок',
            'moderation' => 'on_moderation',
        ]);
    }

    public function test_destroy_soft_deletes_blog_and_redirects_to_admin(): void
    {
        $blog = Blog::create([
            'title' => 'Удаляемый блог',
            'moderation' => 'on_moderation',
        ]);

        $response = $this->delete(route('blogs.destroy', $blog));

        $response->assertRedirect(route('blogs.admin'))
            ->assertSessionHas('status', 'Блог удалён.');

        $this->assertSoftDeleted('blogs', ['id' => $blog->id]);
    }
}
