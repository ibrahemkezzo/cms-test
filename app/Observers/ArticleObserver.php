<?php

namespace App\Observers;

use App\Models\Article;
use Illuminate\Support\Facades\Cache;

class ArticleObserver
{
private function clearArticleCache(Article $article): void
    {
        // Flush all cache since file driver doesn't support tags or wildcards
        Cache::flush();

        // Or, if you want more targeted, forget known keys (but lists are dynamic, so flush is simpler for now)
        Cache::forget("article.{$article->id}");
        Cache::forget("article.slug.{$article->slug}");

        if ($article->isDirty('slug')) {
            Cache::forget("article.slug.{$article->getOriginal('slug')}");
        }
    }

    public function created(Article $article): void
    {
        $this->clearArticleCache($article);
    }

    public function updated(Article $article): void
    {
        $this->clearArticleCache($article);
    }

    public function deleted(Article $article): void
    {
        $this->clearArticleCache($article);
    }

    public function forceDeleted(Article $article): void
    {
        $this->clearArticleCache($article);
    }
}
