<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Services\ArticleService;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function __construct(protected ArticleService $service) {}

    public function index(Request $request)
    {
        $filters = $request->only(['title', 'category_id', 'is_published']);
        $articles = $this->service->all($filters);

        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        $categories = Category::all();
        $tags = Tag::all();
        return view('admin.articles.form', compact('categories', 'tags'));
    }

    public function store(StoreArticleRequest $request)
    {
        $this->service->store($request->validated(), $request->file('image'), $request->input('tags', []));

        return redirect()->route('dashboard.articles.index')->with('success', __('Article created successfully'));
    }

    public function show(Article $article)
    {
        $article->load(['category', 'author', 'tags']);
        return view('admin.articles.show', compact('article'));
    }

    public function edit(Article $article)
    {
        $categories = Category::all();
        $tags = Tag::all();
        return view('admin.articles.form', compact('article', 'categories', 'tags'));
    }

    public function update(UpdateArticleRequest $request, Article $article)
    {
        $this->service->update($article, $request->validated(), $request->file('image'), $request->input('tags', []));

        return redirect()->route('dashboard.articles.index')->with('success', __('Article updated successfully'));
    }

    public function destroy(Article $article)
    {
        $this->service->delete($article);
        return redirect()->route('dashboard.articles.index')->with('success', __('Article deleted successfully'));
    }

    public function togglePublish(Article $article)
    {
        $this->service->togglePublish($article);
        return back()->with('success', __('Publish status updated'));
    }
}
