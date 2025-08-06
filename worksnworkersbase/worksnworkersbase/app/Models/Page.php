<?php

namespace App\Models;

use App\Helpers\CommonHelper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class Page extends Model
{
    protected $table = 'pages';

    const IMAGE_FOLDER = 'pages';

    protected $fillable = [
    		'name',
    		'slug',
    		'content',
    		'image',
    		'id',
    		'short_content',
    		'order_by',
    		'status',
    		'parent_id',
    ];

    public static function imagePath() {
        return public_path('/uploads/' . self::IMAGE_FOLDER);
    }

    public function getImagePathAttribute()
    {
        if(Storage::disk('uploads')->exists($this->image))
            return asset('uploads/' . $this->image);

        return asset('frontend/images/image_not_found.png');
    }

    public static function getChildPage($id, $order = '')
    {
        $pages = DB::table('pages')->where('parent_id',$id);

        if(!empty($order) && is_array($order))
            $pages = $pages->orderBy($order['field'], $order['sortOrder']);
        else
            $pages = $pages->orderBy('id','desc');

        return $pages->get();
    }

    public function parent()
    {
        return $this->belongsTo('App\Models\Page', 'parent_id');
    }

    public function child()
    {
        return $this->hasMany('App\Models\Page', 'parent_id', 'id');
    }

    public function getRouteKeyName()
    {
        return 'slug';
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
