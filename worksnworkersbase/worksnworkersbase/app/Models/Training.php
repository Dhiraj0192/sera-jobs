<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Training extends Model
{
    use HasFactory;

    protected $fillable = [
        'candidate_id',
        'institution',
        'subject',
        'from',
        'to',
        'currently_studying',
        'description',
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
            if(isset($model->currently_studying) && !empty($model->currently_studying))
                $model->to = null;

            $model->candidate_id = empty($model->candidate_id) ? auth()->user()->id : $model->candidate_id;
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
