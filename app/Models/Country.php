<?php /** @noinspection ALL */

namespace App\Models;

use App\Traits\Translatable;
use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Country extends Model implements HasMedia, TranslatableContract
{
    use HasSlug, Translatable, InteractsWithMedia;

    protected $fillable =  [
        "code",
        "slug"
    ];

    public $translatedAttributes = ['name'];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('flag')->useDisk('flag-s3');
    }

    public function getSlugOptions() : SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug');
    }
}
