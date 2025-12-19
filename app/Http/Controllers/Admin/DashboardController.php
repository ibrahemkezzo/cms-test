<?php

// app/Http/Controllers/Admin/DashboardController.php (Controller نظيف تمامًا - Thin Controller)
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DashboardStatsService;

class DashboardController extends Controller
{
    public function __construct(protected DashboardStatsService $statsService)
    {
    }

    public function index()
    {
        $stats = $this->statsService->getStats();
        $recentArticles = $this->statsService->getRecentArticles(5);

        return view('admin.index', compact('stats', 'recentArticles'));
    }
}
