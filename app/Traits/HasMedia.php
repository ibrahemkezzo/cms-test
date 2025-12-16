<?php

namespace App\Traits;

use Illuminate\Support\Collection;
use App\Models\Media;

trait HasMedia
{
    /**
     * MorphMany relation with Media model.
     */
    public function media(): \Illuminate\Database\Eloquent\Relations\MorphMany
    {
        return $this->morphMany(Media::class, 'model');
    }

    /**
     * Get media for a specific collection.
     */
    public function getMedia(string $collection = 'default'): Collection
    {
        return $this->media()->where('collection_name', $collection)->orderBy('order_column')->get();
    }

    /**
     * Add media to model.
     */
    public function addMedia($file, string $collection = 'default'): Media
    {
        $path = $file->store('media', 'public');
        $media = $this->media()->create([
            'collection_name' => $collection,
            'name' => $file->getClientOriginalName(),
            'file_name' => $path,
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'disk' => 'public',
        ]);

        return $media;
    }

    /**
     * Clear media collection.
     */
    public function clearMediaCollection(string $collection): void
    {
        $this->getMedia($collection)->each->delete();
    }

    /**
     * Find media by ID.
     */
    public function findMedia(int $mediaId): ?Media
    {
        return $this->media()->find($mediaId);
    }

    /**
     * Delete single media by ID.
     */
    public function deleteMedia(int $mediaId): bool
    {
        $media = $this->findMedia($mediaId);

        if ($media) {
            return $media->delete();
        }

        return false;
    }
}
