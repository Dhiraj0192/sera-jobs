<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class WorkExperience extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'experience';

    protected $fillable = [
        'candidate_id',
        'organization',
        'location',
        'designation',
        'from',
        'to',
        'currently_working',
        'description'
    ];

    public function candidate(){
        return $this->belongsTo('App\Models\User');
    }

    public function abortIfNotOwner($user = null, $errorCode = 403){
        if($user == null)
            $user = Auth::user();

        if($this->candidate_id != $user->id)
            abort($errorCode);
        
        return true;
    }

    public static function boot()
    {
        parent::boot();

        self::creating(function ($model) {
            if(isset($model->currently_working) && !empty($model->currently_working))
                $model->to = null;

            $model->candidate_id = empty($model->candidate_id) ? auth()->user()->id : $model->candidate_id;
        });

        self::created(function ($model) {
            // ... code here
        });

        self::updating(function ($model) {
            if(isset($model->currently_working) && !empty($model->currently_working))
                $model->to = null;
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
