<?php

namespace App\Services;

use App\Interfaces\ArticleRepositoryInterface;
use App\Interfaces\UploadInterface;
use App\Models\Article;
use App\Models\Tag;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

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

    /**
     * Create new article
     */
    public function store(array $data, ?array $featuredImages = [], array $tagsInput = []): Article
    {
        $data['user_id'] = Auth::id();

        if($data['is_published']){
            $data['published_at'] = now();
        }

        $article = $this->repository->create($data);
        // Handle featured image using HasMedia trait
        // dd($featuredImages);

        if (isset($featuredImages) && is_array($featuredImages)) {
                foreach ($featuredImages as $image) {
                    // dd($image);
                    if ($image instanceof UploadedFile) {
                        $article->addMedia($image, 'gallery');
                    }
                }
            }

        // Handle tags: create new ones if not exist, then sync
        $tagIds = $this->resolveTags($tagsInput);
        $article->tags()->sync($tagIds);

        return $article;
    }

    /**
     * Update existing article
     */
    public function update(Article $article, array $data, ?array $featuredImages = [], array $tagsInput = []): bool
    {
        $updated = $this->repository->update($article, $data);

        if ($updated) {
            // Replace featured image if new one uploaded
            if (isset($featuredImages) && is_array($featuredImages)) {
                foreach ($featuredImages as $image) {
                    if ($image instanceof UploadedFile) {
                        $article->addMedia($image, 'gallery');
                    }
                }
            }

            // Handle tags
            $tagIds = $this->resolveTags($tagsInput);
            $article->tags()->sync($tagIds);
        }

        return $updated;
    }

    /**
     * Toggle publish status
     */
    public function togglePublish(Article $article): bool
    {
        return $this->repository->update($article, [
            'is_published' => !$article->is_published,
            'published_at' => $article->is_published ? null : now(),
        ]);
    }

    /**
     * Delete article and its media
     */
    public function delete(Article $article): bool
    {
        // Delete all media collections (featured + content images if using media for content too)
        $article->load('media');

        // dd(is_array($article->media));
        if (isset($article->media)) {
                foreach ($article->media as $image) {
                    $article->deleteMedia($image->id);
                }
            }

        return $this->repository->delete($article);
    }

    /**
     * Resolve tags: accept names or IDs, create new tags if name doesn't exist
     */
    protected function resolveTags(array $tagsInput): array
    {
        $tagIds = [];

        foreach ($tagsInput as $tag) {
            if (is_numeric($tag) && Tag::find($tag)) {
                // Existing tag ID
                $tagIds[] = (int)$tag;
            } else {
                // New tag name
                $tagName = trim($tag);
                if ($tagName === '') {
                    continue;
                }

                $existingTag = Tag::where('name', $tagName)->first();

                if ($existingTag) {
                    $tagIds[] = $existingTag->id;
                } else {
                    $newTag = Tag::create([
                        'name' => $tagName,
                        'slug' => Str::slug($tagName),
                    ]);
                    $tagIds[] = $newTag->id;
                }
            }
        }

        return $tagIds;
    }
}
