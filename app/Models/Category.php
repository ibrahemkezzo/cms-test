<?php

namespace App\Models;

use App\Traits\HasSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory, HasSlug, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
        'icon',
        'parent_id',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected $slug_source = 'name';

    /**
     * Get the articles belonging to the category.
     */
    // public function articles()
    // {
    //     return $this->hasMany(Article::class);
    // }

    /**
     * Get the parent category.
     */
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    /**
     * Get the subcategories.
     */
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    /**
     * Scope a query to search by name or description.
     */
    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if ($search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
        }
        return $query;
    }

    /**
     * Scope a query to filter by active status.
     */
    public function scopeActive(Builder $query, ?bool $active = true): Builder
    {
        return $query->where('is_active', $active);
    }

    /**
     * Scope a query to sort by order.
     */
    public function scopeSorted(Builder $query): Builder
    {
        return $query->orderBy('sort_order');
    }
}
