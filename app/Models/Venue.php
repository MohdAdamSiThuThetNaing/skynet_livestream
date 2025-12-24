<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Venue extends Model implements HasMedia
{
    use HasSlug, InteractsWithMedia;

    protected $fillable =  [
        "address",
        "capacity",
        "name",
        "city",
        "country",
        "image",
        "name",
        "slug",
        "surface",
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('image')->useDisk('venue-s3');
    }

    public function getSlugOptions() : SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name_en')
            ->saveSlugsTo('slug');
    }
}
