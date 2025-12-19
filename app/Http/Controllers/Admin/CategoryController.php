<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    protected $service;

    public function __construct(CategoryService $service)
    {
        $this->service = $service;
        $this->authorizeResource(Category::class);
    }

    public function index(): View
    {
        $categories = $this->service->paginate(request()->all());
        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        // $categories = Category::active()->get();  // for parent_id select
        return view('admin.categories.form');
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $this->service->create($request->validated());
        return redirect()->route('dashboard.categories.index')->with('message', [
            'type'    => 'success',
            'content' => __('Category Created successfully.'),
        ]);
    }

    public function show(Category $category): View
    {
        // $category->load('articles');
        return view('admin.categories.show', compact('category'));
    }

    public function edit(Category $category): View
    {
        $categories = Category::active()->where('id', '!=', $category->id)->get();  // exclude self for parent
        return view('admin.categories.form', compact('category', 'categories'));
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $this->service->update($category, $request->validated());
        return redirect()->route('dashboard.categories.index')->with('message', [
            'type'    => 'success',
            'content' => __('Category Updated successfully.'),
        ]);
    }

    public function destroy(Category $category): RedirectResponse
    {
        try {
            $this->service->delete($category);
            return redirect()->route('dashboard.categories.index')->with('message', [
            'type'    => 'success',
            'content' => __('Category Deleted successfully.'),
        ]);
        } catch (\Exception $e) {
            return redirect()->route('dashboard.categories.index')->with('message', [
            'type'    => 'error',
            'content' => __("Error Category Deleted not successful.{{$e}}"),
            // 'img'     => asset('images/congrats.gif'),
        ]);
        }
    }
}
