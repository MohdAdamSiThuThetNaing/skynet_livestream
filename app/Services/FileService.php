<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;

class FileService
{
    public function upload(Model $model, string $file_name,string $collection_name)
    {
        if (request()->hasFile($file_name)) {
            $model->clearMediaCollection($collection_name);

            $model->addMedia(request()->file($file_name))
                ->toMediaCollection($collection_name);
        }
    }

}
