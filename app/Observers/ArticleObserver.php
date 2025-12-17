<?php

namespace App\Observers;

use App\Models\Article;
use Illuminate\Support\Facades\Cache;

class ArticleObserver
{

    private function clearArticleCache(Article $article): void
    {
        Cache::tags(['articles'])->flush();

        Cache::forget("article.{$article->id}");
        Cache::forget("article.slug.{$article->slug}");

        if ($article->isDirty('slug')) {
            Cache::forget("article.slug.{$article->getOriginal('slug')}");
        }
    }
    /**
     * Handle the Article "created" event.
     */
    public function created(Article $article): void
    {
        $this->clearArticleCache($article);
    }

    /**
     * Handle the Article "updated" event.
     */
    public function updated(Article $article): void
    {
        $this->clearArticleCache($article);
    }

    /**
     * Handle the Article "deleted" event.
     */
    public function deleted(Article $article): void
    {
        $this->clearArticleCache($article);
    }

    /**
     * Handle the Article "restored" event.
     */
    public function restored(Article $article): void
    {

    }

    /**
     * Handle the Article "force deleted" event.
     */
    public function forceDeleted(Article $article): void
    {
        $this->clearArticleCache($article);
    }
}
