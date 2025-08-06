<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Session;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'role_id', 'password', 'phone', 'address', 'image', 'edited_image', 'cv'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function getImagePathAttribute()
    {
        if(!empty($this->edited_image))
            return $this->edited_image;

        if(!empty($this->image) && Storage::disk('uploads')->exists($this->image))
            return asset('uploads/' . $this->image);

        return asset('images/avatar.png');
    }

    public function getImageThumbPathAttribute()
    {
        if(!empty($this->edited_image))
            return $this->edited_image;

        if(!empty($this->image) && Storage::disk('uploads')->exists('thumbs/' . $this->image))
            return asset('uploads/thumbs/' . $this->image);

        return asset('images/avatar.png');
    }

    public function getOriginalImagePathAttribute(){
        if(!empty($this->image) && Storage::disk('uploads')->exists($this->image))
            return asset('uploads/' . $this->image);

        return asset('images/avatar.png');
    }

    public function getCvPathAttribute()
    {
        if(!empty($this->cv) && Storage::disk('uploads')->exists($this->cv))
            return asset('uploads/' . $this->cv);

        return false;
    }

    /**
     * Get the role associated with the user.
     */
    public function role(){
        return $this->belongsTo('App\Models\Role');
    }

    public function educations(){
        return $this->hasMany('App\Models\Education', 'candidate_id' );
    }

    public function preferedJobCategories(){
        return $this->belongsToMany(Category::class, 'prefered_job_categories', 'candidate_id', 'category_id');
    }

    public function workExperiences(){
        return $this->hasMany('App\Models\WorkExperience', 'candidate_id' );
    }

    public function skills(){
        return $this->hasMany('App\Models\Skill', 'candidate_id' );
    }

    public function trainings(){
        return $this->hasMany('App\Models\Training', 'candidate_id' );
    }

    public function employerDetail(){
        return $this->hasOne('App\Models\EmployerDetail', 'employer_id' );
    }

    public function jobs(){
        return $this->hasMany('App\Models\Job', 'employer_id');
    }

    public function active_jobs(){
        return $this->hasMany('App\Models\Job', 'employer_id')->where('status', 1)->where('deadline', '>=', date('Y-m-d'));
    }

    public function recent_active_jobs(){
        return $this->hasMany('App\Models\Job', 'employer_id')->where('status', 1)->where('deadline', '>=', date('Y-m-d'))->where('created_at', '>=', date("Y-m-d H:i:s", strtotime("-12 month")));
    }

    public function isAdmin(){
        return $this->role->slug == 'admin' ? true : false;
    }

    public function isEmployer(){
        return $this->role->slug == 'employer' ? true : false;
    }

    public function isCandidate(){
        return $this->role->slug == 'candidate' ? true : false;
    }

    public function setImpersonating($id)
    {
        Session::put('impersonate', $id);
    }

    public function stopImpersonating()
    {
        Session::forget('impersonate');
    }

    public function isImpersonating()
    {
        return Session::has('impersonate');
    }

}
