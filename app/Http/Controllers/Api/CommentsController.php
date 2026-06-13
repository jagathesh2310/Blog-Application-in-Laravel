<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;

class CommentsController extends Controller
{
    /**
     * Get all comments for an article.
     */
    public function index(Article $article): AnonymousResourceCollection
    {
        $comments = $article->comments()
            ->whereNull('parent_id')
            ->with(['user', 'replies.user'])
            ->latest()
            ->paginate(10);

        return CommentResource::collection($comments);
    }

    /**
     * Store a new comment.
     */
    public function store(CommentRequest $request, Article $article): JsonResponse
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $comment = Comment::create([
            'content' => $request->validated('content'),
            'article_id' => $article->id,
            'user_id' => Auth::id(),
            'parent_id' => $request->validated('parent_id'),
        ]);

        $comment->load('user');

        return response()->json(
            new CommentResource($comment),
            201
        );
    }

    /**
     * Get a specific comment with replies.
     */
    public function show(Comment $comment): CommentResource
    {
        $comment->load(['user', 'replies.user']);

        return new CommentResource($comment);
    }

    /**
     * Update a comment.
     */
    public function update(CommentRequest $request, Comment $comment): CommentResource
    {
        $this->authorize('update', $comment);

        $comment->update($request->validated());

        return new CommentResource($comment->fresh(['user']));
    }

    /**
     * Delete a comment.
     */
    public function destroy(Comment $comment): JsonResponse
    {
        $this->authorize('delete', $comment);

        $comment->delete();

        return response()->json(null, 204);
    }
}
