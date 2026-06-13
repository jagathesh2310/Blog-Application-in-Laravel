<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CategoriesController extends Controller
{
    /**
     * Get all categories with pagination.
     */
    public function index(): AnonymousResourceCollection
    {
        $categories = Category::query()
            ->withCount('articles')
            ->paginate(15);

        return CategoryResource::collection($categories);
    }

    /**
     * Get a single category with its articles.
     */
    public function show(Category $category): CategoryResource
    {
        $category->loadCount('articles');

        return new CategoryResource($category);
    }

    /**
     * Get articles in a category.
     */
    public function articles(Category $category): AnonymousResourceCollection
    {
        $articles = $category->articles()
            ->where('status', 'published')
            ->with(['user', 'tags'])
            ->latest()
            ->paginate(15);

        return \App\Http\Resources\ArticleResource::collection($articles);
    }
}
