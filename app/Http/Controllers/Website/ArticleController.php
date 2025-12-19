<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Interfaces\ArticleRepositoryInterface;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class ArticleController extends Controller
{

    public function __construct(protected ArticleRepositoryInterface $repository) {}

    // Standard index for initial load
    public function index(Request $request)
    {
        $filters = [
            'title' => $request->query('title'), // البحث الشامل عبر title
            'category_id' => $request->query('category_id'),
            'is_published' => true,
        ];

        $articles = $this->repository->all($filters);

        $categories = \App\Models\Category::orderBy('name')->get();

        $category = $filters['category_id']
            ? \App\Models\Category::find($filters['category_id'])
            : null;

        return view('website.articles.list', compact('articles', 'categories', 'category'));
    }

    // API endpoint for AJAX filtering (clean, reusable, follows SOLID via repository)
    public function apiIndex(Request $request)
    {
        $filters = [
            'title' => $request->query('title'), // نفس البحث الشامل في API
            'category_id' => $request->query('category_id'),
            'is_published' => true,
        ];

        $articles = $this->repository->all($filters);

        $articles->withPath(route('articles.index'));
        $articles->appends(['category_id' => $request->category_id, 'title' => $request->title]);

        return response()->json([
            'articles' => $articles->items(),
            'pagination' => $articles->links('components.partials.website.website-pagination')->toHtml(),
        ]);
    }

    public function show(string $slug)
    {
        // Use findBySlug for SEO-friendly URLs (best practice)
        $article = $this->repository->findBySlug($slug);

        if (!$article || !$article->is_published) {
            abort(404); // Security: Hide unpublished
        }

        // Fetch related articles (cached via repository)
        $relatedArticles = $this->repository->getRelated($article, 4);
        // dd($relatedArticles);
        $article->load(['media', 'author', 'tags', 'category']);

        return view('website.articles.show', compact('article', 'relatedArticles'));
    }
}
