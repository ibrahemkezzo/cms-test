<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait FilterableTrait
{
    /**
     * Apply dynamic search filter to the query across multiple fields.
     *
     * @param Builder $query
     * @param ?string $search
     * @param array $fields Fields to search in (e.g., ['name', 'email'])
     * @return Builder
     */
    public function applySearchFilter(Builder $query, ?string $search, array $fields = []): Builder
    {
        if (!$search || empty($fields)) {
            return $query;
        }

        return $query->where(function ($q) use ($search, $fields) {
            foreach ($fields as $field) {
                $q->orWhere($field, 'like', "%{$search}%");
            }
        });
    }
}
