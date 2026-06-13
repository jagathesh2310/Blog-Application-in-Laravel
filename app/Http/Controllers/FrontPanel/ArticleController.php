<?php

declare(strict_types=1);

namespace App\Http\Controllers\FrontPanel;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::query()
            ->where('status', 'published')
            ->latest()
            ->paginate(10);

        return view('front-panel.articles', compact('articles'));
    }

    public function show(Article $article)
    {
        // Load related data with eager loading
        $article->load(['comments.user', 'tags', 'category', 'user']);

        // Record view if user is authenticated
        if (Auth::check()) {
            $user = Auth::user();
            if (!$user->hasViewedArticle($article)) {
                $user->viewedArticles()->attach($article, ['like' => false]);
            }
        }

        return view('front-panel.article', compact('article'));
    }
}
