<?php

namespace App\Models;

use App\Helpers\CommonHelper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Job extends Model
{
    protected $table = 'jobs';

    protected $fillable = [
        'title',
        'slug',
        'employer_id',
        'category_id',
        'salary_negotiable',
        'min_salary',
        'max_salary',
        'experience',
        'skills',
        'location',
        'description',
        'job_specification',
        'job_type',
        'job_level',
        'qualification',
        'gender',
        'deadline',
        'vacant_post',
        'views',
        'status',
    ];

    public function employer(){
        return $this->belongsTo('App\Models\User');
    }
    
    public function category(){
        return $this->belongsTo('App\Models\Category');
    }

    public function applications(){
        return $this->hasMany('App\Models\JobApplication', 'job_id', 'id');
    }

    public function applicationsWithCoverLetterFile(){
        return $this->hasMany('App\Models\JobApplication', 'job_id', 'id')->whereNotNull('cover_letter_file');
    }

    public function declinedApplications() {
        return $this->hasMany('App\Models\JobApplication', 'job_id', 'id')->where('status', 0);
    }

    public function acceptedApplications() {
        return $this->hasMany('App\Models\JobApplication', 'job_id', 'id')->where('status', 1);
    }

    public function processingApplications() {
        return $this->hasMany('App\Models\JobApplication', 'job_id', 'id')->where('status', 2);
    }

    public function interviewedApplications() {
        return $this->hasMany('App\Models\JobApplication', 'job_id', 'id')->where('status', 3);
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
            $model->slug = CommonHelper::generateSlug($model->table, $model->title);
            $model->employer_id = empty($model->employer_id) ? auth()->user()->id : $model->employer_id;

            $model->experience = is_null($model->experience) ? 0 : $model->experience;
        });

        self::created(function ($model) {
            // ... code here
        });

        self::updating(function ($model) {
            if($model->isDirty('title'))
                $model->slug = CommonHelper::generateSlug($model->table, $model->title);

            $model->experience = is_null($model->experience) ? 0 : $model->experience;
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
