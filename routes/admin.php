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
    ->middleware(['auth'])
    ->as('dashboard.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('can:access-dashboard')->name('index');
        Route::resource('users', UserController::class)->names('users');
        Route::resource('roles', RoleController::class)->names('roles');
        Route::resource('permissions', PermissionController::class)->names('permissions');
        Route::resource('categories', CategoryController::class)->names('categories');
        Route::get('profile', [ProfileController::class, 'index'])->name('profile.show');
        Route::post('settings', [SettingsController::class, 'update'])->name('settings.update');
        Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::post('uploads/images', [UploadController::class, 'image'])->name('dashboard.uploads.image');

        Route::resource('articles', ArticleController::class)->names('dashboard.articles');
        Route::post('articles/{article}/toggle-publish', [ArticleController::class, 'togglePublish'])
            ->name('dashboard.articles.toggle-publish');

        Route::resource('tags', TagController::class)->names('dashboard.tags');
    });
