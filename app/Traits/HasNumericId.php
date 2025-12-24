<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Model;

trait HasNumericId
{
    public static function bootHasNumericId()
    {
        self::creating(function (Model $model){
            $uuid = self::generateUniqueUuid();
            $model->uuid = $uuid;
        });
    }

    public static function generateUniqueUuid() {

        $uuid = generate_numeric_id();

        if (self::where('uuid', $uuid)->exists()) {
            return self::generateUniqueUuid();
        }

        return $uuid;
    }
}
