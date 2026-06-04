<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Post extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia, HasSlug;

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'title_ar',
        'excerpt_ar',
        'content_ar',
        'published_at',
        'is_published',
        'view_count',
        'meta_title',
        'meta_description',
        'meta_title_ar',
        'meta_description_ar',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'is_published' => 'boolean',
        'view_count' => 'integer',
    ];

    /**
     * Get options for generating the slug.
     */
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug');
    }

    /**
     * Spatie Media Library Collections
     */
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('post_featured')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);
    }

    /**
     * Spatie Media Library Conversions
     */
    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('webp')
            ->format('webp')
            ->quality(80);

        $this->addMediaConversion('preview')
            ->width(800)
            ->height(600)
            ->sharpen(10)
            ->format('webp');

        $this->addMediaConversion('thumb')
            ->width(150)
            ->height(150)
            ->sharpen(10)
            ->format('webp');
    }

    /**
     * Scope to filter published posts.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->where(function ($q) {
                $q->whereNull('published_at')
                  ->orWhere('published_at', '<=', now());
            });
    }

    /**
     * Multilingual Accessors
     */
    public function getTitleAttribute($value)
    {
        return app()->getLocale() === 'ar' && $this->title_ar ? $this->title_ar : $value;
    }

    public function getExcerptAttribute($value)
    {
        return app()->getLocale() === 'ar' && $this->excerpt_ar ? $this->excerpt_ar : $value;
    }

    public function getContentAttribute($value)
    {
        return app()->getLocale() === 'ar' && $this->content_ar ? $this->content_ar : $value;
    }

    public function getMetaTitleAttribute($value)
    {
        return app()->getLocale() === 'ar' && $this->meta_title_ar ? $this->meta_title_ar : $value;
    }

    public function getMetaDescriptionAttribute($value)
    {
        return app()->getLocale() === 'ar' && $this->meta_description_ar ? $this->meta_description_ar : $value;
    }
}
