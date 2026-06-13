<?php

declare(strict_types=1);

namespace App\Http\Controllers\FrontPanel;

use App\Http\Controllers\Controller;
use App\Models\Tag;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::query()
            ->withCount('articles')
            ->paginate(12);

        return view('front-panel.tags', compact('tags'));
    }

    public function show(Tag $tag)
    {
        $articles = $tag->articles()
            ->where('status', 'published')
            ->latest()
            ->paginate(10);

        return view('front-panel.tag', compact('tag', 'articles'));
    }
}
