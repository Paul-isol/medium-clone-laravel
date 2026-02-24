<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [PostController::class, 'index'])->name('dashboard');
    Route::get('posts/create', [PostController::class, 'create'])->name('post.create');
    Route::post('posts/store', [PostController::class, 'store'])->name('post.store');
});

require __DIR__.'/settings.php';
