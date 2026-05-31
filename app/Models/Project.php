<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Project extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia, HasSlug;

    protected $fillable = [
        'title',
        'slug',
        'service_id',
        'vehicle_brand',
        'vehicle_model',
        'vehicle_year',
        'location',
        'problem_description',
        'work_completed',
        'materials_used',
        'result_summary',
        'title_ar',
        'problem_description_ar',
        'work_completed_ar',
        'materials_used_ar',
        'result_summary_ar',
        'completion_date',
        'is_featured',
        'is_active',
        'meta_title',
        'meta_description',
        'meta_title_ar',
        'meta_description_ar',
    ];

    protected $casts = [
        'vehicle_year' => 'integer',
        'completion_date' => 'date',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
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
        $this->addMediaCollection('project_before')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);

        $this->addMediaCollection('project_after')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);

        $this->addMediaCollection('project_gallery')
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
     * Relationships
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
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

    public function getProblemDescriptionAttribute($value)
    {
        return app()->getLocale() === 'ar' && $this->problem_description_ar ? $this->problem_description_ar : $value;
    }

    public function getWorkCompletedAttribute($value)
    {
        return app()->getLocale() === 'ar' && $this->work_completed_ar ? $this->work_completed_ar : $value;
    }

    public function getMaterialsUsedAttribute($value)
    {
        return app()->getLocale() === 'ar' && $this->materials_used_ar ? $this->materials_used_ar : $value;
    }

    public function getResultSummaryAttribute($value)
    {
        return app()->getLocale() === 'ar' && $this->result_summary_ar ? $this->result_summary_ar : $value;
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
