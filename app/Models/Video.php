<?php

namespace App\Models;

use App\Traits\HasNumericId;
use CyrildeWit\EloquentViewable\Contracts\Viewable;
use CyrildeWit\EloquentViewable\InteractsWithViews;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use Spatie\Tags\HasTags;

class Video extends Model implements HasMedia, Viewable
{
    use HasTags, HasSlug, InteractsWithMedia, InteractsWithViews, SoftDeletes, HasNumericId;

    protected $fillable = [
        "title", "description", "url", "user_id", "is_show"
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('feature_image')
            ->useFallbackUrl(default_image())
            ->useDisk('video-s3');
    }

    public function getSlugOptions() : SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom(['title'])
            ->saveSlugsTo('slug')
            ->allowDuplicateSlugs();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
