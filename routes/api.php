<?php

use App\Http\Controllers\Api\ArticlesController;
use App\Http\Controllers\Api\CategoriesController;
use App\Http\Controllers\Api\CommentsController;
use App\Http\Controllers\Api\TagsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Public routes
Route::apiResource('articles', ArticlesController::class)->only(['index', 'show']);
Route::apiResource('categories', CategoriesController::class)->only(['index', 'show']);
Route::apiResource('tags', TagsController::class)->only(['index', 'show']);

// Article search and filtering
Route::get('articles/search', [ArticlesController::class, 'search']);
Route::get('articles/category/{category_id}', [ArticlesController::class, 'byCategory']);

// Categories articles
Route::get('categories/{category}/articles', [CategoriesController::class, 'articles']);

// Tags articles
Route::get('tags/{tag}/articles', [TagsController::class, 'articles']);

// Comments (public read, authenticated write)
Route::get('articles/{article}/comments', [CommentsController::class, 'index']);
Route::get('comments/{comment}', [CommentsController::class, 'show']);

// Protected routes (require authentication)
Route::middleware('auth:sanctum')->group(function () {
    // Create articles and manage own articles
    Route::post('articles', [ArticlesController::class, 'store']);
    Route::patch('articles/{article}', [ArticlesController::class, 'update']);
    Route::delete('articles/{article}', [ArticlesController::class, 'destroy']);

    // Comments
    Route::post('articles/{article}/comments', [CommentsController::class, 'store']);
    Route::patch('comments/{comment}', [CommentsController::class, 'update']);
    Route::delete('comments/{comment}', [CommentsController::class, 'destroy']);
});
