<?php

// app/Services/DashboardStatsService.php
namespace App\Services;

use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class DashboardStatsService
{
    private const CACHE_TTL = 3600; // 1 ساعة كاش للإحصائيات (best practice: تقليل الضغط على DB)

    /**
     * Get all dashboard statistics (cached for performance)
     */
    public function getStats(): array
    {
        return Cache::remember('dashboard.stats', self::CACHE_TTL, function () {
            return [
                // Users
                'users' => User::count(),
                'users_growth' => $this->calculateGrowth(User::class, 'created_at'),

                // Articles
                'articles' => Article::count(),
                'articles_growth' => $this->calculateGrowth(Article::class, 'created_at'),
                'published_articles' => Article::published()->count(),

                // Categories
                'categories' => Category::count(),

                // Comments
                'comments' => Comment::count(),
                'pending_comments' => Comment::where('is_approved', false)->count(),

                // Contacts
                'unread_contacts' => Contact::where('is_read', false)->count(),

                // Views (افترض وجود حقل views_count في articles)
                // 'total_views' => Article::sum('views_count') ?? 0,
            ];
        });
    }

    /**
     * Get recent published articles for dashboard widget
     */
    public function getRecentArticles(int $limit = 5)
    {
        return Article::with(['category', 'author', 'media'])
            ->published()
            ->latest('published_at')
            ->limit($limit)
            ->get();
    }

    /**
     * Calculate percentage growth compared to previous month
     */
    private function calculateGrowth(string $model, string $column, string $period = 'month'): float
    {
        $current = $model::where($column, '>=', now()->subMonth())->count();
        $previous = $model::whereBetween($column, [now()->subMonths(2), now()->subMonth()])->count();

        if ($previous === 0) {
            return $current > 0 ? 100.0 : 0.0;
        }

        return round((($current - $previous) / $previous) * 100, 1);
    }
}
