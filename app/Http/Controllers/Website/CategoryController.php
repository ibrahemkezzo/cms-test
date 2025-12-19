<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Interfaces\ArticleRepositoryInterface;
use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function __construct(protected CategoryService $service,protected ArticleRepositoryInterface $repository)
    {
    }
    public function index()
    {
        $categories = $this->service->paginate(request()->all());
        return view('website.categories.index', compact('categories'));
    }

    public function show(string $slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail(); // SEO-friendly

        // Use repository for articles (Dependency Inversion, SOLID)
        $filters = ['category_id' => $category->id, 'is_published' => true];
        $articles = $this->repository->all($filters);

        $categories = Category::orderBy('name')->get(); // For sidebar (cached if possible)

        // Reuse the articles list view, passing $category for title customization
        return view('website.articles.list', compact('articles', 'categories', 'category'));
    }


}
