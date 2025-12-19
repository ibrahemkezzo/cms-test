<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait HasSlug
{
    public static function bootHasSlug(): void
    {
        static::creating(fn($model) => $model->generateUniqueSlug());
        static::updating(function ($model) {
            if ($model->isDirty($model->slugSourceColumn())) {
                $model->generateUniqueSlug();
            }
        });
    }

    protected function slugSourceColumn(): string
    {
        return $this->slug_source ?? 'name';
    }

    public function generateUniqueSlug(): void
    {
        $source = $this->{$this->slugSourceColumn()} ?? 'item';
        $base = Str::slug($source);
        $slug = $base;
        $count = 1;

        $query = static::where('slug', $slug)->where('id', '!=', $this->id ?? 0);

        // No store_id
        while ($query->exists()) {
            $slug = "{$base}-" . $count++;
        }

        $this->slug = $slug;
    }
}
