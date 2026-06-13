<?php

declare(strict_types=1);

namespace App\Http\Controllers\FrontPanel;

use App\Http\Controllers\Controller;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::query()
            ->withCount('articles')
            ->paginate(12);

        return view('front-panel.categories', compact('categories'));
    }

    public function show(Category $category)
    {
        $articles = $category->articles()
            ->where('status', 'published')
            ->latest()
            ->paginate(10);

        return view('front-panel.category', compact('category', 'articles'));
    }
}
