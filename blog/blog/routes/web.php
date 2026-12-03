<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BlogController::class, 'index'])->name('blogs.index');
Route::get('/create', [BlogController::class, 'create'])->name('blogs.create');
Route::post('/', [BlogController::class, 'store'])->name('blogs.store');

Route::get('/admin', [BlogController::class, 'admin'])->name('blogs.admin');

Route::get('/admin/comments', [CommentController::class, 'admin'])->name('comments.admin');
Route::patch('/admin/comments/{comment}/publish', [CommentController::class, 'publish'])->name('comments.publish');
Route::patch('/admin/comments/{comment}/reject', [CommentController::class, 'reject'])->name('comments.reject');
Route::delete('/admin/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

Route::delete('/admin/{blog}', [BlogController::class, 'destroy'])->name('blogs.destroy');
Route::patch('/admin/{blog}/moderation', [BlogController::class, 'unmoderate'])->name('blogs.unmoderate');
Route::patch('/admin/{blog}/publish', [BlogController::class, 'published'])->name('blogs.published');
Route::get('/admin/{blog}/edit', [BlogController::class, 'edit'])->name('blogs.edit');
Route::put('/admin/{blog}', [BlogController::class, 'update'])->name('blogs.update');

Route::get('/blogs/{blog}/comments', [CommentController::class, 'show'])->name('comments.show');
Route::post('/blogs/{blog}/comments', [CommentController::class, 'store'])->name('comments.store')->middleware('throttle:6,1');
