<?php

namespace App\Services;

use App\Interfaces\UploadInterface;
use App\Repositories\ArticleRepositoryInterface;
use App\Models\Article;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;

class ArticleService
{
    public function __construct(
        protected ArticleRepositoryInterface $repository,
        protected UploadInterface $upload
    ) {}

    public function all(array $filters = []): \Illuminate\Pagination\LengthAwarePaginator
    {
        return $this->repository->all($filters);
    }

    public function find(int $id): ?Article
    {
        return $this->repository->findById($id);
    }

    public function store(array $data, ?UploadedFile $image, array $tags = []): Article
    {
        if ($image) {
            $data['image'] = $this->upload->upload($image, 'articles', 'public');
        }

        $data['user_id'] = Auth::id();

        $article = $this->repository->create($data);
        $article->tags()->sync($tags);

        return $article;
    }

    public function update(Article $article, array $data, ?UploadedFile $image, array $tags = []): bool
    {
        if ($image) {
            if ($article->image) {
                $this->upload->deleteIfExists($article->image);
            }
            $data['image'] = $this->upload->upload($image, 'articles', 'public');
        }

        $updated = $this->repository->update($article, $data);

        if ($updated) {
            $article->tags()->sync($tags);
        }

        return $updated;
    }

    public function togglePublish(Article $article): bool
    {
        return $this->repository->update($article, [
            'is_published' => !$article->is_published,
            'published_at' => $article->is_published ? null : now(),
        ]);
    }

    public function delete(Article $article): bool
    {
        if ($article->image) {
            $this->upload->deleteIfExists($article->image);
        }

        return $this->repository->delete($article);
    }
}
