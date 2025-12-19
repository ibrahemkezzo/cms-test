<?php

namespace App\Repositories;

use App\Interfaces\ArticleRepositoryInterface;
use App\Models\Article;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class EloquentArticleRepository implements ArticleRepositoryInterface
{
   private const CACHE_TTL = 43200; // 12 ساعات

    public function all(array $filters = []): LengthAwarePaginator
    {
        $page = request('page', 1);
        $perPage = request('per_page', setting_get('items_per_page', 25));

        // دعم فلتر title للبحث الشامل (أو search للتوافق مع الكود القديم)
        $searchTerm = $filters['title'] ?? $filters['search'] ?? null;

        $cacheKey = 'articles.all.' . md5(json_encode($filters) . $perPage) . '.page.' . $page;

        $query = Article::query()
            ->with(['category', 'author', 'tags', 'media'])
            ->when(isset($filters['is_published']), fn($q) => $q->where('is_published', $filters['is_published']))
            ->when($filters['category_id'] ?? null, fn($q, $id) => $q->where('category_id', $id))
            ->when($searchTerm, function ($q) use ($searchTerm) {
                $q->where(function ($q) use ($searchTerm) {
                    // البحث في عنوان المقال
                    $q->where('title', 'like', "%{$searchTerm}%")
                      // البحث في محتوى المقال
                      ->orWhere('content', 'like', "%{$searchTerm}%")
                      // البحث في اسم القسم
                      ->orWhereHas('category', fn($q) => $q->where('name', 'like', "%{$searchTerm}%"))
                      // البحث في أسماء التاغات
                      ->orWhereHas('tags', fn($q) => $q->where('name', 'like', "%{$searchTerm}%"));
                });
            })
            ->orderByDesc('created_at');

        // لا نستخدم الكاش عند وجود بحث لضمان نتائج دقيقة وحديثة
        if ($searchTerm) {
            return $query->paginate($perPage);
        }

        return Cache::remember($cacheKey, self::CACHE_TTL, fn() => $query->paginate($perPage));
    }

    public function findById(int $id): ?Article
    {
        return Cache::remember("article.{$id}", self::CACHE_TTL, function () use ($id) {
            return Article::with(['category', 'author', 'tags'])->find($id);
        });
    }

    public function findBySlug(string $slug): ?Article
    {
        return Cache::remember("article.slug.{$slug}", self::CACHE_TTL, function () use ($slug) {
            return Article::with(['category', 'author', 'tags'])->where('slug', $slug)->first();
        });
    }

    // New method: Get related articles based on shared tags (priority) or same category (fallback)
    // Follows best practices: Efficient query with union, exclude self, published only, limit for performance
   public function getRelated(Article $article, int $limit = 4): Collection
    {
        $cacheKey = "article.related.{$article->id}.limit.{$limit}"; // Uncomment for production

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($article, $limit) {
            $tagIds = $article->tags->pluck('id');

            // Priority: Articles sharing tags (use published scope for DRY)
            $byTags = Article::query()
                ->with(['media']) // For featured_image_url (efficient)
                ->where('id', '!=', $article->id)
                ->published()
                ->whereHas('tags', fn($q) => $q->whereIn('tags.id', $tagIds)) // Qualified 'tags.id' to fix ambiguity
                ->orderByDesc('published_at')
                ->limit($limit)
                ->get(); // Fetch as collection
            // Fallback: Articles in same category if not enough from tags
            $needed = $limit - $byTags->count();
            if ($needed > 0 && $article->category_id) {
                $byCategory = Article::query()
                    ->with(['media'])
                    ->where('id', '!=', $article->id)
                    ->published()
                    ->where('category_id', $article->category_id)
                    ->whereDoesntHave('tags', fn($q) => $q->whereIn('tags.id', $tagIds)) // Qualified, avoid duplicates
                    ->orderByDesc('published_at')
                    ->limit($needed)
                    ->get();

                return $byTags->merge($byCategory); // Merge collections (safer than union on builders)
            }

            return $byTags;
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
