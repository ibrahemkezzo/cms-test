<?php

namespace App\Services;

use App\Models\Tag;
use Illuminate\Pagination\LengthAwarePaginator;

class TagService
{
    public function all(array $filters = []): LengthAwarePaginator
    {
        $query = Tag::query();

        if (!empty($filters['search'])) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }

        return $query->orderBy('name')->paginate(request('per_page', 25));
    }

    public function find(int $id): ?Tag
    {
        return Tag::find($id);
    }

    public function store(array $data): Tag
    {
        return Tag::create($data);
    }

    public function update(Tag $tag, array $data): bool
    {
        return $tag->update($data);
    }

    public function delete(Tag $tag): bool
    {
        return $tag->delete();
    }
}
