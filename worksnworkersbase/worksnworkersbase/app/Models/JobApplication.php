<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class JobApplication extends Model
{
    protected $fillable = [
        'job_id',
        'candidate_id',
        'cover_letter',
        'cover_letter_file',
        'status'
    ];

    public function getCoverLetterPathAttribute()
    {
        if(!empty($this->cover_letter_file) && Storage::disk('uploads')->exists($this->cover_letter_file))
            return asset('uploads/' . $this->cover_letter_file);

        return false;
    }

    public function candidate()
    {
        return $this->belongsTo(User::class, 'candidate_id');
    }

    public function job()
    {
        return $this->belongsTo(Job::class, 'job_id');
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
            $model->candidate_id = empty($model->candidate_id) ? auth()->user()->id : $model->candidate_id;
        });

        self::created(function ($model) {
            // ... code here
        });

        self::updating(function ($model) {
            // ... code here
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
