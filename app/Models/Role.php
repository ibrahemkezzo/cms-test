<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Spatie\Permission\Models\Role as ModelsRole;

class Role extends ModelsRole
{
    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if ($search) {
            $query->where('name', 'like', "%{$search}%");  // أو أضف fields أخرى لو لزم
        }
        return $query;
    }
}
