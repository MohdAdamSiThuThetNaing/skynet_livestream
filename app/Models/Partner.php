<?php /** @noinspection PhpSuperClassIncompatibleWithInterfaceInspection */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Partner extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        "name",
        "url",
        "is_show"
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('image')->useDisk('partner-s3');
    }
}
