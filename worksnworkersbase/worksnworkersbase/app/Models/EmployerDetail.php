<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class EmployerDetail extends Model
{
    protected $fillable = [
        'employer_id',
        'established_date',
        'land_line_number',
        'team_size',
        'description',
        'facebook',
        'twitter',
        'linkedin',
        'instagram',
        'website'
    ];

    public function employer(){
        return $this->belongsTo('App\Models\User');
    }

    public function abortIfNotOwner($user = null, $errorCode = 403){
        if($user == null)
            $user = Auth::user();

        if($this->employer_id != $user->id)
            abort($errorCode);
        
        return true;
    }

    public static function boot()
    {
        parent::boot();

        self::creating(function ($model) {
            if(isset($model->currently_studying) && !empty($model->currently_studying))
                $model->to = null;

            $model->employer_id = empty($model->employer_id) ? auth()->user()->id : $model->employer_id;
        });

        self::created(function ($model) {
            // ... code here
        });

        self::updating(function ($model) {
            if(isset($model->currently_studying) && !empty($model->currently_studying))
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
