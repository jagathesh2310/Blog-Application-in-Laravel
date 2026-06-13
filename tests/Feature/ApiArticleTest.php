<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiArticleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
    }

    public function test_can_list_published_articles_via_api()
    {
        $category = Category::factory()->create();
        $user = User::factory()->create();

        Article::factory(5)->create([
            'status' => 'published',
            'user_id' => $user->id,
            'category_id' => $category->id,
        ]);

        $response = $this->getJson('/api/articles');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'title', 'content', 'status', 'user_id', 'category_id'],
                ],
            ]);
    }

    public function test_can_view_single_article_via_api()
    {
        $category = Category::factory()->create();
        $user = User::factory()->create();

        $article = Article::factory()->create([
            'status' => 'published',
            'user_id' => $user->id,
            'category_id' => $category->id,
        ]);

        $response = $this->getJson("/api/articles/{$article->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.id', $article->id)
            ->assertJsonPath('data.title', $article->title);
    }

    public function test_can_search_articles_via_api()
    {
        $category = Category::factory()->create();
        $user = User::factory()->create();

        Article::factory()->create([
            'title' => 'Laravel Mastery Guide',
            'status' => 'published',
            'user_id' => $user->id,
            'category_id' => $category->id,
        ]);

        Article::factory()->create([
            'title' => 'PHP Best Practices',
            'status' => 'published',
            'user_id' => $user->id,
            'category_id' => $category->id,
        ]);

        $response = $this->getJson('/api/articles/search?q=Laravel');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }

    public function test_authenticated_user_can_create_article_via_api()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        $data = [
            'title' => 'New API Article',
            'content' => 'Content via API',
            'status' => 'draft',
            'user_id' => $user->id,
            'category_id' => $category->id,
        ];

        $response = $this->actingAs($user)->postJson('/api/articles', $data);

        $response->assertStatus(201)
            ->assertJsonPath('data.title', 'New API Article');

        $this->assertDatabaseHas('articles', [
            'title' => 'New API Article',
        ]);
    }
}
