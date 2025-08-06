<?php

namespace App\Models;

use App\Helpers\CommonHelper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Category extends Model
{
    protected $table = 'categories';

	const FOLDER_PATH = 'category';

	protected $fillable = [
    		'id',
    		'name',
    		'slug',
    		'image',
    		'parent_id',
    		'description',
            'type',
    		'featured',
    		'menu',
            'order',
    ];

    protected $casts = [
        'parent_id' =>  'integer',
        'featured'  =>  'boolean',
        'menu'      =>  'boolean'
    ];

    public static function folderPath() 
    {
        return self::FOLDER_PATH;
    }

    public function getImagePathAttribute()
    {
        if(Storage::disk('uploads')->exists($this->image))
            return asset('uploads/' . $this->image);

        return asset('images/tag.png');
    }

    public function parent()
    {
        return $this->belongsTo('App\Models\Category', 'parent_id');
    }

    public function child()
    {
        return $this->hasMany('App\Models\Category', 'parent_id', 'id');
    }

    public function jobs()
    {
        return $this->hasMany(Job::class)/* ->with('detail') */;
    }

    public function active_jobs(){
        return $this->hasMany(Job::class)->where('status', 1)->where('deadline', '>=', date('Y-m-d'));
    }

    public function recent_active_jobs(){
        return $this->hasMany(Job::class)->where('status', 1)->where('deadline', '>=', date('Y-m-d'))->where('created_at', '>=', date("Y-m-d H:i:s", strtotime("-1 month")));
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
