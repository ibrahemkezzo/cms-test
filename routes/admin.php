<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RBAC\PermissionController;
use App\Http\Controllers\Admin\RBAC\ProfileController;
use App\Http\Controllers\Admin\RBAC\RoleController;
use App\Http\Controllers\Admin\RBAC\UserController;
use App\Http\Controllers\Admin\SettingsController;
use Illuminate\Support\Facades\Route;

Route::prefix('/admin')
    ->middleware(['auth'])
    ->as('dashboard.')
    ->group(function () {
        Route::get('/dashboard',[DashboardController::class,'index'])->middleware('can:access-dashboard')->name('index');
        Route::resource('users', UserController::class)->names('users');
        Route::resource('roles', RoleController::class)->names('roles');
        Route::resource('permissions', PermissionController::class)->names('permissions');
        Route::get('profile', [ProfileController::class, 'index'])->name('profile.show');
        Route::get('settings',[SettingsController::class,'index'])->name('settings.index');
        Route::post('settings',[SettingsController::class,'update'])->name('settings.update');

});
