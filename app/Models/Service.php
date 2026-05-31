<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Service extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia, HasSlug;

    protected $fillable = [
        'title',
        'slug',
        'short_description',
        'description',
        'title_ar',
        'short_description_ar',
        'description_ar',
        'is_active',
        'sort_order',
        'meta_title',
        'meta_description',
        'meta_title_ar',
        'meta_description_ar',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Get the options for generating the slug.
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
        $this->addMediaCollection('service_featured')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);

        $this->addMediaCollection('service_gallery')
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
            ->width(400)
            ->height(300)
            ->sharpen(10)
            ->format('webp');

        $this->addMediaConversion('thumb')
            ->width(150)
            ->height(150)
            ->sharpen(10)
            ->format('webp');
    }

    /**
     * Relationships
     */
    public function projects(): HasMany
    {
        return $this->hasMany(Project::class)->orderBy('completion_date', 'desc');
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(Faq::class)->orderBy('sort_order', 'asc');
    }

    public function galleryImages(): HasMany
    {
        return $this->hasMany(GalleryImage::class)->orderBy('sort_order', 'asc');
    }

    /**
     * Multilingual Accessors
     */
    public function getTitleAttribute($value)
    {
        return app()->getLocale() === 'ar' && $this->title_ar ? $this->title_ar : $value;
    }

    public function getShortDescriptionAttribute($value)
    {
        return app()->getLocale() === 'ar' && $this->short_description_ar ? $this->short_description_ar : $value;
    }

    public function getDescriptionAttribute($value)
    {
        return app()->getLocale() === 'ar' && $this->description_ar ? $this->description_ar : $value;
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
