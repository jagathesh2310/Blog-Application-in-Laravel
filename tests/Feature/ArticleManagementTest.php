<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class ArticleManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->category = Category::factory()->create();
    }

    public function test_user_can_view_published_articles()
    {
        $article = Article::factory()->create([
            'status' => 'published',
            'user_id' => $this->user->id,
            'category_id' => $this->category->id,
        ]);

        $response = $this->get(route('front-panel.articles.index'));

        $response->assertStatus(200);
    }

    public function test_user_can_view_single_article()
    {
        $article = Article::factory()->create([
            'status' => 'published',
            'user_id' => $this->user->id,
            'category_id' => $this->category->id,
        ]);

        $response = $this->get(route('front-panel.article.show', $article));

        $response->assertStatus(200);
    }

    public function test_authenticated_user_can_create_article()
    {
        $this->actingAs($this->user);

        $data = [
            'title' => 'Test Article',
            'content' => 'This is a test article',
            'status' => 'draft',
            'user_id' => $this->user->id,
            'category_id' => $this->category->id,
        ];

        $response = $this->post(route('articles.store'), $data);

        $this->assertDatabaseHas('articles', [
            'title' => 'Test Article',
        ]);
    }

    public function test_user_can_update_own_article()
    {
        $this->actingAs($this->user);

        $article = Article::factory()->create([
            'user_id' => $this->user->id,
            'category_id' => $this->category->id,
        ]);

        $data = [
            'title' => 'Updated Title',
            'content' => 'Updated Content',
            'status' => 'published',
            'user_id' => $this->user->id,
            'category_id' => $this->category->id,
        ];

        $response = $this->patch(route('articles.update', $article), $data);

        $this->assertDatabaseHas('articles', [
            'id' => $article->id,
            'title' => 'Updated Title',
        ]);
    }

    public function test_user_cannot_update_others_article()
    {
        $otherUser = User::factory()->create();
        $this->actingAs($this->user);

        $article = Article::factory()->create([
            'user_id' => $otherUser->id,
            'category_id' => $this->category->id,
        ]);

        $data = [
            'title' => 'Hacked Title',
            'content' => 'Hacked Content',
            'status' => 'published',
            'user_id' => $otherUser->id,
            'category_id' => $this->category->id,
        ];

        $this->patch(route('articles.update', $article), $data);

        $this->assertDatabaseMissing('articles', [
            'id' => $article->id,
            'title' => 'Hacked Title',
        ]);
    }
}
