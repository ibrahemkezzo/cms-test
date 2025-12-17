<?php

namespace App\Repositories;

use App\Models\Article;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class EloquentArticleRepository implements ArticleRepositoryInterface
{
    private const CACHE_TTL = 43200; // 12 ساعات

    public function all(array $filters = []): LengthAwarePaginator
    {
        $page = request('page', 1);
        $perPage = request('per_page', 25);
        $cacheKey = 'articles.all.' . md5(json_encode($filters) . $perPage) . '.page.' . $page;

        return Cache::tags(['articles'])->remember($cacheKey, self::CACHE_TTL, function () use ($filters, $perPage) {
            return Article::query()
                ->with(['category', 'author', 'tags'])
                ->when($filters['title'] ?? null, fn($q, $title) => $q->where('title', 'like', "%{$title}%"))
                ->when($filters['category_id'] ?? null, fn($q, $id) => $q->where('category_id', $id))
                ->when(isset($filters['is_published']), fn($q) => $q->where('is_published', $filters['is_published']))
                ->orderByDesc('created_at')
                ->paginate($perPage);
        });
    }

    public function findById(int $id): ?Article
    {
        return Cache::tags(['articles'])->remember("article.{$id}", self::CACHE_TTL, function () use ($id) {
            return Article::with(['category', 'author', 'tags'])->find($id);
        });
    }

    public function findBySlug(string $slug): ?Article
    {
        return Cache::tags(['articles'])->remember("article.slug.{$slug}", self::CACHE_TTL, function () use ($slug) {
            return Article::with(['category', 'author', 'tags'])->where('slug', $slug)->first();
        });
    }

    public function create(array $data): Article
    {
        return Article::create($data);
    }

    public function update(Article $article, array $data): bool
    {
        return $article->update($data);
    }

    public function delete(Article $article): bool
    {
        return $article->delete();
    }
}
