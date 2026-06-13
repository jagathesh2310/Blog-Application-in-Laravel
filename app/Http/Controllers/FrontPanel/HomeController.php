<?php

declare(strict_types=1);

namespace App\Http\Controllers\FrontPanel;

use App\Http\Controllers\Controller;
use App\Models\Article;

class HomeController extends Controller
{
    public function index()
    {
        $latestArticles = Article::query()
            ->where('status', 'published')
            ->latest()
            ->limit(6)
            ->get();

        // Get popular articles by view count
        $popularArticles = Article::query()
            ->where('status', 'published')
            ->withCount('likedUsers')
            ->latest()
            ->limit(6)
            ->get();

        return view('front-panel.index', compact('latestArticles', 'popularArticles'));
    }
}
