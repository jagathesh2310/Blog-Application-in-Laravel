<?php

use App\Http\Controllers\BackPanel\AdminDashboard;
use App\Http\Controllers\BackPanel\CategoryController;
use App\Http\Controllers\BackPanel\HomeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::group([
    'as' => 'back-panel.',
    'prefix' => 'back-panel',
    'middleware' => ['auth'],
], function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // Admin roles management - REST resource (admin only)
    Route::middleware('role:admin')->group(function () {
        Route::resource('roles', AdminDashboard::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

        // Role assignment
        Route::get('roles-assign', [AdminDashboard::class, 'roleassign'])->name('roles.assign');
        Route::post('roles-assign', [AdminDashboard::class, 'assign'])->name('roles.assign.store');

        // Categories management - REST resource
        Route::resource('categories', CategoryController::class);
    });

    // Logout
    Route::post('logout', function () {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        return redirect('/login');
    })->name('logout');
});
