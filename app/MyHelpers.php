<?php

namespace App;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class MyHelpers
{

    /**
     * @param string $originalName
     * @return string
     */
    public static function encryptFileName(string $originalName): string{
        return substr(md5(time() . $originalName), 0, 80);
    }

    /**
     * @param UploadedFile $file
     * @param string $path
     * @return string
     */
    public static function uploadFile( $file, string $path){
        // encrypt the file name
        $extension = $file->getClientOriginalExtension();
        $encryptedName = self::encryptFileName($file->getClientOriginalName() . time());
        $fileName = $encryptedName . '.' . $extension;
        $file->move($path, $fileName);
        return $fileName;
    }

    public static function uploadImage($image, string $relativePath): string{
        $extension = $image->getClientOriginalExtension();
        $encryptedName = self::encryptFileName($image->getClientOriginalName() . time());
        $fileName = $encryptedName . '.' . $extension;
        
        $fullPath = public_path($relativePath);
        if (!file_exists($fullPath)) {
            mkdir($fullPath, 0775, true);
        }
        
        try {
            $img = \Intervention\Image\ImageManagerStatic::make($image->getRealPath());
            
            // Resize if width > 1920 to save bandwidth, maintaining aspect ratio
            if ($img->width() > 1920) {
                $img->resize(1920, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });
            }
            
            // Save with 85% quality to significantly reduce file size
            $img->save($fullPath . '/' . $fileName, 85);
            return $fileName;
        } catch (\Exception $e) {
            // Fallback for types unsupported by Intervention Image (e.g. SVG)
            $image->move($fullPath, $fileName);
            return $fileName;
        }
    }
}
