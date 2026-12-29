<?php


namespace App\Http\Services;

use Illuminate\Support\Facades\Storage;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Models\Category;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Str;


class MediaService {

    private static function getDisk() {
        return Storage::disk('public');
    }

    public static function uploud ($image, $modelPath, $options=['width' => 120, 'heigth' => 120]) {
        $ext   = strtolower($image->getClientOriginalExtension());
        $fileName = Str::uuid() . '.' . $ext;
        $path     =  $modelPath . $fileName;
        $manager = ImageManager::usingDriver(Driver::class);
        $img = $manager->decodePath($image->getRealPath())
            ->scale(width: $options['width'], height: $options['heigth']);
        $encoded = $img->encodeUsingFileExtension($ext, quality: 90);
        self::getDisk()->put($path, $encoded->toString());
        return $path;
    }
}


