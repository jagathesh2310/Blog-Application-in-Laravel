<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ArticleResource;
use App\Http\Resources\TagResource;
use App\Models\Tag;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TagsController extends Controller
{
    /**
     * Get all tags with pagination.
     */
    public function index(): AnonymousResourceCollection
    {
        $tags = Tag::query()
            ->withCount('articles')
            ->paginate(15);

        return TagResource::collection($tags);
    }

    /**
     * Get a single tag with its articles.
     */
    public function show(Tag $tag): TagResource
    {
        $tag->loadCount('articles');

        return new TagResource($tag);
    }

    /**
     * Get articles with a specific tag.
     */
    public function articles(Tag $tag): AnonymousResourceCollection
    {
        $articles = $tag->articles()
            ->where('status', 'published')
            ->with(['user', 'category'])
            ->latest()
            ->paginate(15);

        return ArticleResource::collection($articles);
    }
}
