<?php

namespace App\Providers;

use App\Interfaces\UploadInterface;
use App\Services\SettingService;
use App\Services\UploadService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Singleton للـ SettingService
        $this->app->singleton(SettingService::class);

        // Singleton للـ UploadInterface (ربط بالـ Implementation)
        $this->app->singleton(UploadInterface::class, UploadService::class);

        $this->app->bind(
            \App\Repositories\ArticleRepositoryInterface::class,
            \App\Repositories\EloquentArticleRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (file_exists(base_path('app/Helpers/helpers.php'))) {
            require_once base_path('app/Helpers/helpers.php');
        }
    }
}
