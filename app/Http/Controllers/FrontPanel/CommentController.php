<?php

declare(strict_types=1);

namespace App\Http\Controllers\FrontPanel;

use App\Http\Controllers\Controller;
use App\Http\Requests\CommentRequest;
use App\Models\Article;
use App\Models\Comment;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    /**
     * Store a newly created comment in storage.
     */
    public function store(CommentRequest $request, Article $article)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        Comment::create([
            'content' => $request->validated('content'),
            'article_id' => $article->id,
            'user_id' => Auth::id(),
            'parent_id' => $request->validated('parent_id'),
        ]);

        return redirect()->back()->with('message', 'Comment added successfully');
    }

    /**
     * Remove the specified comment from storage.
     */
    public function destroy(Comment $comment)
    {
        $this->authorize('delete', $comment);

        $comment->delete();

        return redirect()->back()->with('message', 'Comment deleted successfully');
    }
}
