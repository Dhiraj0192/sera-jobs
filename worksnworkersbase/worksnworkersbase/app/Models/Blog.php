<?php

namespace App\Models;

use App\Helpers\CommonHelper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use App\Helpers\StringHelper;

class Blog extends Model
{
    protected $table = 'blogs';

    const FOLDER_PATH = 'blogs';

    protected $fillable = [
    		'id',
    		'name',
    		'slug',
    		'content',
    		'image',
    		'status',
    ];

    public static function folderPath() 
    {
        return self::FOLDER_PATH;
    }

    public function getImagePathAttribute()
    {
        if(Storage::disk('uploads')->exists($this->image))
            return asset('uploads/' . $this->image);

        return '#';
    }

    public function getExcerptAttribute()
    {
        // return StringHelper::truncate($this->content, '', 200);
        return mb_strimwidth($this->content, 0, 200, '...');
    }

    public function getCreatedAtAttribute($date)
    {
        $date = new Carbon($date);
   		return $date->format('Y-m-d');
    }

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public static function boot()
    {
        parent::boot();

        self::creating(function ($model) {
            $model->slug = CommonHelper::generateSlug($model->table, $model->name);
        });

        self::created(function ($model) {
            // ... code here
        });

        self::updating(function ($model) {
            if($model->isDirty('name'))
                $model->slug = CommonHelper::generateSlug($model->table, $model->name);
        });

        self::updated(function ($model) {
            // ... code here
        });

        self::deleting(function ($model) {
            // ... code here
        });

        self::deleted(function ($model) {
            // ... code here
        });
    }
    
}
