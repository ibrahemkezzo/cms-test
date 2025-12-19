<?php

namespace App\Models;

use App\Observers\ArticleObserver;
use App\Traits\HasMedia;
use App\Traits\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Str;

class Article extends Model
{
    use HasFactory, HasSlug, HasMedia;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'image',
        'category_id',
        'user_id',
        'is_published',
        'published_at'
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    protected $appends  = [
        'featured_image_url',
        'excerpt',
    ];

    protected $slug_source = 'title';

    protected static function booted()
    {
        static::observe(ArticleObserver::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tags(): MorphToMany
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }

    public function comments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Comment::class)->where('is_approved', true)->orderByDesc('created_at');
    }

    public function pendingComments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Comment::class)->where('is_approved', false);
    }
    public function scopePublished($query)
    {
        return $query->where('is_published', true)
            ->where('published_at', '<=', now());
    }

    public function getFeaturedImageUrlAttribute()
    {
        if ($this->media->count() > 0) {
            return  $this->media->first()->getUrl();
        }
        // جلب أول صورة من مجموعة 'gallery' أو إعادة صورة افتراضية
        return setting_get('default_articale_banner', asset('website/images/blog/01.jpg'));
    }

    public function getExcerptAttribute()
    {
        return Str::limit(strip_tags(html_entity_decode($this->content)), 120);
    }
}
