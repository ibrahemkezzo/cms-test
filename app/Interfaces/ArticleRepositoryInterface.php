<?php

namespace App\Repositories;

use App\Models\Article;
use Illuminate\Pagination\LengthAwarePaginator;

interface ArticleRepositoryInterface
{
    public function all(array $filters = []): LengthAwarePaginator;
    public function findById(int $id): ?Article;
    public function findBySlug(string $slug): ?Article;
    public function create(array $data): Article;
    public function update(Article $article, array $data): bool;
    public function delete(Article $article): bool;
}
