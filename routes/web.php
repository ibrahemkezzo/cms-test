<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Website\ArticleController;
use App\Http\Controllers\Website\CategoryController;
use App\Http\Controllers\Website\ProfileController as WebsiteProfileController;
use App\Http\Controllers\Website\WebsiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WebsiteController::class,'index'])->name('home');

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/show/profile', [WebsiteProfileController::class, 'info'])->name('profile.info');
    Route::get('/setting/profile', [WebsiteProfileController::class, 'setting'])->name('profile.setting');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::resource('articles', ArticleController::class)->scoped([
    'article' => 'slug',
])->names('articles');
Route::get('/api/articles', [ArticleController::class, 'apiIndex'])->name('api.articles.index');
Route::resource('categories', CategoryController::class)->names('categories');
Route::post('/articles/{article}/comments', [App\Http\Controllers\Website\CommentController::class, 'store'])->name('comments.store');
Route::get('/contact', [App\Http\Controllers\Website\ContactController::class, 'index'])->name('contact');
Route::post('/contact', [App\Http\Controllers\Website\ContactController::class, 'store'])->name('contact.store');

require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
