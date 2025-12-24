<?php /** @noinspection PhpSuperClassIncompatibleWithInterfaceInspection */

namespace App\Models;

use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Ads extends Model implements HasMedia
{
    use InteractsWithMedia, HasSlug, Filterable;

    protected $table = 'ads';

    protected $fillable = [
        'name',
        'page',
        'slug',
        'is_active',
        'url'
    ];

    protected $casts = [
        "is_active" => "boolean"
    ];

    public function getSlugOptions() : SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom(['name'])
            ->saveSlugsTo('slug')
            ->allowDuplicateSlugs();
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('image')
            ->useFallbackUrl(asset("images/default/kyawngyaar-large.png"))
            ->useDisk('ads-s3');
    }
}
