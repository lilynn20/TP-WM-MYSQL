<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ArticleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $article = \App\Models\Article::with('user')->first();

    return view('home', compact('article'));
})->name('home');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/dashboard', fn() => view('dashboard'))
    ->middleware('auth')
    ->name('dashboard');

Route::get('/admin', fn() => view('admin'))
    ->middleware(['auth', 'role:admin'])
    ->name('admin');

Route::middleware('auth')->resource('articles', ArticleController::class);