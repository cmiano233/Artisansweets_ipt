<?php

namespace App\Traits;

use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

trait ImageUploadTrait
{
    public function uploadImage($file, $folder = 'products', $width = 800, $height = 800)
    {
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        
        $path = storage_path('app/public/' . $folder);
        
        if (!file_exists($path)) {
            mkdir($path, 0777, true);
        }
        
        $image = Image::make($file);
        $image->fit($width, $height);
        $image->save($path . '/' . $filename);
        
        return $folder . '/' . $filename;
    }

    public function deleteImage($path)
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
            return true;
        }
        return false;
    }
}