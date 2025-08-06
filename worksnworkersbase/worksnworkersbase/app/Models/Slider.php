<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Slider extends Model
{
	const FOLDER_PATH = 'sliders';

    protected $casts = [
        'status' => 'boolean'
    ];

    protected $fillable = [
        'label',
        'title',
        'image',
        'button_text',
        'button_link',
        'short_description',
        'status',
        'order_by',
    ];

    public static function folderPath() {
        return self::FOLDER_PATH;
    }

    public function getImagePathAttribute(){
        if(Storage::disk('uploads')->exists($this->image))
            return asset('uploads/' . $this->image);

        return '#';

        // return url(self::FOLDER_PATH . '/' . $this->image);
    }
}
