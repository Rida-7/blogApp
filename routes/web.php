<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\CommentLikeController;

Route::get('/', function() {
        return redirect()->route('posts.index');
    });
Route::get('auth/register', [AuthController::class, 'showRegister'])->name('auth.register');
Route::post('auth/register', [AuthController::class, 'register'])->name('register');

Route::get('auth/login', [AuthController::class, 'showLogin'])->name('auth.login');
Route::post('auth/login', [AuthController::class, 'login'])->name('login');

Route::get('logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::resource('posts', PostController::class);

    Route::post('posts/{post}/toggleSave', [PostController::class, 'toggleSave'])->name('posts.toggleSave');
    Route::get('saved-posts', [PostController::class, 'savedPosts'])->name('posts.saved');

    Route::post('posts/{post}/comment', [CommentController::class, 'store'])->name('comments.store');

    Route::post('comments/{comment}/reply', [CommentController::class, 'reply'])->name('comments.reply');
    Route::delete('comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
    Route::post('comments/{comment}/like', [CommentLikeController::class, 'toggle'])->name('comments.like');
});
