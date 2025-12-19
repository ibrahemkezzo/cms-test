<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RBAC\PermissionController;
use App\Http\Controllers\Admin\RBAC\ProfileController;
use App\Http\Controllers\Admin\RBAC\RoleController;
use App\Http\Controllers\Admin\RBAC\UserController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\UploadController;
use Illuminate\Support\Facades\Route;

Route::prefix('/admin')
    ->middleware(['auth', 'can:access-dashboard'])
    ->as('dashboard.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('index');
        Route::resource('users', UserController::class)->names('users');
        Route::resource('roles', RoleController::class)->names('roles');
        Route::resource('permissions', PermissionController::class)->names('permissions');
        Route::resource('categories', CategoryController::class)->names('categories');
        Route::get('profile', [ProfileController::class, 'index'])->name('profile.show');
        Route::post('settings', [SettingsController::class, 'update'])->middleware('can:manage-settings')->name('settings.update');
        Route::get('settings', [SettingsController::class, 'index'])->middleware('can:manage-settings')->name('settings.index');
        Route::post('uploads/images', [UploadController::class, 'image'])->name('uploads.image');
        Route::post('uploads/delete-unused', [UploadController::class, 'deleteUnused'])
            ->name('uploads.delete-unused');
        Route::post('uploads/delete-single', [UploadController::class, 'deleteSingle'])->name('uploads.delete-single');

        Route::resource('articles', ArticleController::class)->names('articles');
        Route::post('articles/{article}/toggle-publish', [ArticleController::class, 'togglePublish'])
            ->name('articles.toggle-publish');
        Route::delete('articles/{article}/media/{media}', [ArticleController::class, 'deleteMedia'])
            ->name('articles.delete-media');

        Route::get('comments', [App\Http\Controllers\Admin\CommentController::class, 'index'])->name('comments.index');
        Route::get('comments/{comment}', [App\Http\Controllers\Admin\CommentController::class, 'show'])->name('comments.show');
        Route::post('comments/{comment}/approve', [App\Http\Controllers\Admin\CommentController::class, 'approve'])
        ->name('comments.approve');
        Route::post('comments/{comment}/reject', [App\Http\Controllers\Admin\CommentController::class, 'reject'])->name('comments.reject');
        Route::delete('comments/{comment}', [App\Http\Controllers\Admin\CommentController::class, 'destroy'])->name('comments.destroy');
        Route::get('contacts', [App\Http\Controllers\Admin\ContactController::class, 'index'])->name('contacts.index');
        Route::get('contacts/{contact}', [App\Http\Controllers\Admin\ContactController::class, 'show'])->name('contacts.show');
        Route::post('contacts/{contact}/read', [App\Http\Controllers\Admin\ContactController::class, 'markAsRead'])->name('contacts.read');
        Route::delete('contacts/{contact}', [App\Http\Controllers\Admin\ContactController::class, 'destroy'])->name('contacts.destroy');

        // Route::resource('tags', TagController::class)->names('tags');
    });
