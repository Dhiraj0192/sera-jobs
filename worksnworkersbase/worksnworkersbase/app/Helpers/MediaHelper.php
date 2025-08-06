<?php

namespace App\Helpers;

use App\Helpers\CommonHelper;
use Illuminate\Support\Facades\Storage;
use Image;

class MediaHelper
{
    /**
     * THUMBNAIL SIZE
     */
    const THUMB_QUALITY = 100;
    const THUMB_WIDTH = 500;
    const THUMB_HEIGHT = 500;

    public static function upload($file, $directory = '', $thumbnail = true, $aspectRatio = false)
    {
        ini_set('max_execution_time', 0);
        ini_set('memory_limit', '1000M');
        $filenameWithExt = $file->getClientOriginalName();
        $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
        $fileNameToStore = self::rename($filename, $file);
        $location = self::location($directory);
        $file->storeAs($location['path'], $fileNameToStore,  ['disk' => self::storageDisk()]);
        if ($thumbnail == true) {
            $photo = Image::make($file);
            if ($aspectRatio != true) {
                $photo->fit(self::THUMB_WIDTH, self::THUMB_HEIGHT, function ($constraint) {
                    // $constraint->aspectRatio();
                    $constraint->upsize();
                });
            } else {
                $photo->resize(self::THUMB_WIDTH, self::THUMB_HEIGHT, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });
            }
            $photo->encode(self::fileExtension($file), self::THUMB_QUALITY);
            Storage::disk(self::storageDisk())->put($location['thumbPath'] . '/' . $fileNameToStore, $photo);
        }
        $location['filename'] = $fileNameToStore;
        $location['storage'] = $location['path'] . '/' . $fileNameToStore;
        return $location;
    }

    protected static function storageDisk()
    {
        return 'uploads';
    }

    protected static function location($directory = '')
    {
        $result = [];
        $location = $directory . '/' . date('Y') . '/' . date('m');
        $result['path'] = $location;
        $result['thumbPath'] = 'thumbs/' . $location;
        return $result;
    }

    protected static function rename($filename, $file)
    {
        $extension = self::fileExtension($file);
        return CommonHelper::slug($filename) . '_' . substr(str_shuffle(MD5(microtime())), 0, 10) . '.' . $extension;
    }

    protected static function fileExtension($file)
    {
        $extension = $file->getClientOriginalExtension();
        return strtolower($extension);
    }

    public static function destroy($file)
    {
        if(Storage::disk(self::storageDisk())->exists($file))
            Storage::disk(self::storageDisk())->delete($file);

        if(Storage::disk(self::storageDisk())->exists('thumbs/' . $file))
            Storage::disk(self::storageDisk())->delete('thumbs/' . $file);
    }
}
