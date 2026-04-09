
<?php
use App\Http\Controllers\ProductController;
Route::middleware(['auth', 'role:admin'])->resource('products', ProductController::class);

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ArticleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $article = \App\Models\Article::with('user')->first();

    return view('home', compact('article'));
})->name('home');
use App\Http\Controllers\ContactController;
use App\Http\Controllers\RegisterController;
Route::get('/register', [RegisterController::class, 'showForm'])->name('register.form');
Route::post('/register', [RegisterController::class, 'register'])->name('register');
Route::get('/contact', [ContactController::class, 'showForm'])->name('contact.form');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');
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