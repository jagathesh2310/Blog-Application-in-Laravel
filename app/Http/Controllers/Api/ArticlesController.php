<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ArticleRequest;
use App\Http\Resources\ArticleResource;
use App\Models\Article;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ArticlesController extends Controller
{
    /**
     * Get all published articles with pagination.
     */
    public function index(): AnonymousResourceCollection
    {
        $articles = Article::query()
            ->where('status', 'published')
            ->with(['user', 'category', 'tags'])
            ->latest()
            ->paginate(15);

        return ArticleResource::collection($articles);
    }

    /**
     * Store a new article.
     */
    public function store(ArticleRequest $request): JsonResponse
    {
        $this->authorize('create', Article::class);

        $article = Article::create($request->validated());

        return response()->json(
            new ArticleResource($article),
            201
        );
    }

    /**
     * Get a single article by ID.
     */
    public function show(Article $article): ArticleResource
    {
        $this->authorize('view', $article);

        $article->load(['user', 'category', 'tags', 'comments.user']);

        return new ArticleResource($article);
    }

    /**
     * Update an article.
     */
    public function update(ArticleRequest $request, Article $article): ArticleResource
    {
        $this->authorize('update', $article);

        $article->update($request->validated());

        return new ArticleResource($article->fresh());
    }

    /**
     * Delete an article.
     */
    public function destroy(Article $article): JsonResponse
    {
        $this->authorize('delete', $article);

        $article->delete();

        return response()->json(null, 204);
    }

    /**
     * Get articles by category.
     */
    public function byCategory(Request $request): AnonymousResourceCollection
    {
        $categoryId = $request->query('category_id');

        $articles = Article::query()
            ->where('status', 'published')
            ->where('category_id', $categoryId)
            ->with(['user', 'category', 'tags'])
            ->latest()
            ->paginate(15);

        return ArticleResource::collection($articles);
    }

    /**
     * Search articles by title or content.
     */
    public function search(Request $request): AnonymousResourceCollection
    {
        $query = $request->query('q');

        if (!$query || strlen($query) < 3) {
            return ArticleResource::collection(collect([]));
        }

        $articles = Article::query()
            ->where('status', 'published')
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                    ->orWhere('content', 'like', "%{$query}%");
            })
            ->with(['user', 'category', 'tags'])
            ->latest()
            ->paginate(15);

        return ArticleResource::collection($articles);
    }
}
