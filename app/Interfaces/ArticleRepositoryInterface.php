<?php

namespace App\Interfaces;

use App\Models\Article;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ArticleRepositoryInterface
{
    public function all(array $filters = []): LengthAwarePaginator;
    public function findById(int $id): ?Article;
    public function findBySlug(string $slug): ?Article;
    public function getRelated(Article $article, int $limit): Collection;
    public function create(array $data): Article;
    public function update(Article $article, array $data): bool;
    public function delete(Article $article): bool;
}
