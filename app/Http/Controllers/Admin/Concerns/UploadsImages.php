<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\Request;

trait UploadsImages
{
    /** Folder inside /public where the website's images live. Set it in config/admin.php. */
    protected function imageFolder(): string
    {
        return config('admin.image_folder', 'images');
    }

    /** Moves an uploaded file into public/{folder} and returns its filename, or $current if nothing was uploaded. */
    protected function uploadImage(Request $request, string $field = 'image', ?string $current = null): ?string
    {
        if (! $request->hasFile($field)) {
            return $current;
        }

        $file = $request->file($field);
        $name = time() . '-' . preg_replace('/[^A-Za-z0-9._-]/', '-', $file->getClientOriginalName());
        $file->move(public_path($this->imageFolder()), $name);

        return $name;
    }
}
