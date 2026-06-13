<?php

declare(strict_types=1);

namespace App\Http\ViewComposers\FrontPanel;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class SideBarViewComposer
{
    /**
     * Bind data to the view.
     */
    public function compose(View $view): void
    {
        $categories = $this->getCategories();
        $tags = $this->getTags();
        $latestArticles = $this->getLatestArticles();

        $view->with([
            'categories' => $categories,
            'tags' => $tags,
            'latestArticles' => $latestArticles,
        ]);
    }

    /**
     * Get categories from cache or load from database.
     */
    protected function getCategories()
    {
        return Cache::remember('sidebar_categories', 3600, function () {
            return Category::query()
                ->withCount('articles')
                ->get();
        });
    }

    /**
     * Get tags from cache or load from database.
     */
    protected function getTags()
    {
        return Cache::remember('sidebar_tags', 3600, function () {
            return Tag::query()
                ->withCount('articles')
                ->get();
        });
    }

    /**
     * Get latest published articles from cache.
     */
    protected function getLatestArticles()
    {
        return Cache::remember('sidebar_latest_articles', 1800, function () {
            return Article::query()
                ->where('status', 'published')
                ->with(['user', 'category'])
                ->latest()
                ->limit(6)
                ->get();
        });
    }
}
