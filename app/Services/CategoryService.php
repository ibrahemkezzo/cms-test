<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;

class CategoryService
{
    /**
     * Paginate categories with filters.
     */
    public function paginate(array $filters = []): LengthAwarePaginator
    {
        $perPage = $filters['per_page'] ?? setting_get('items_per_page', 25);

        $query = Category::search($filters['search'] ?? null)
            ->active($filters['is_active'] ?? true)
            ->sorted();

        return $query->paginate($perPage == 'all' ? 1000 : $perPage)->withQueryString();
    }

    /**
     * Create a new category.
     */
    public function create(array $data): Category
    {

        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            $data['image'] = app(UploadService::class)->upload($data['image'], 'category_image');
        }
        $category = Category::create($data);

        return $category->fresh();
    }

    /**
     * Update an existing category.
     */
    public function update(Category $category, array $data): Category
    {


        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            if ($category->image) {
                app(UploadService::class)->deleteIfExists($category->image);
            }
            $data['image'] = app(UploadService::class)->upload($data['image'], 'category_image');
        }
        $category->update($data);

        return $category->fresh();
    }

    /**
     * Delete a category if possible.
     */
    public function delete(Category $category): void
    {
        // if ($category->articles()->exists() || $category->children()->exists()) {
        //     throw new \Exception('Cannot delete category with associated articles or subcategories.');
        // }

        if ($category->image) {
            app(UploadService::class)->deleteIfExists($category->image);
        }
        $category->delete();
    }
}
