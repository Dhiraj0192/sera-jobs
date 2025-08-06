<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group(['middleware' => ['candidate', 'verified']], function () {
    Route::get('/dashboard', 'DashboardController@index')->name('candidate.dashboard');
    
    Route::get('/profile', 'ProfileController@index')->name('candidate.profile.index');
    Route::get('/profile/edit', 'ProfileController@edit')->name('candidate.profile.edit');
    Route::patch('/profile/update', 'ProfileController@update')->name('candidate.profile.update');
    Route::delete('/profile/remove-profile-picture', 'ProfileController@remove_profile_picture')->name('candidate.profile.remove-profile-picture');
    // Route::resource('/profile', 'ProfileController', ['as' => 'candidate'])->only(['index', 'edit', 'update']);

    // CV
    Route::resource('/cv', 'CvController', ['as' => 'candidate'])->only(['index', 'store']);

    // Prefered Job Categories
    Route::resource('/prefered-job-categories', 'PreferedJobCategoryController', ['as' => 'candidate'])->only(['index', 'store']);

    // Education
    Route::resource('/education', 'EducationController', ['as' => 'candidate'])->only(['create', 'store', 'edit', 'update', 'destroy']);
    Route::post('/education/get-fields', 'EducationController@getFields')->name('candidate.education.get-fields');

    // WorkExperience
    Route::resource('/work-experience', 'WorkExperienceController', ['as' => 'candidate'])->only(['create', 'store', 'edit', 'update', 'destroy']);
    Route::post('/work-experience/get-fields', 'WorkExperienceController@getFields')->name('candidate.work-experience.get-fields');

    // Skill
    Route::resource('/skill', 'SkillController', ['as' => 'candidate'])->only(['create', 'store', 'edit', 'update', 'destroy']);
    Route::post('/skill/get-fields', 'SkillController@getFields')->name('candidate.skill.get-fields');

    // Training
    Route::resource('/training', 'TrainingController', ['as' => 'candidate'])->only(['create', 'store', 'edit', 'update', 'destroy']);
    Route::post('/training/get-fields', 'TrainingController@getFields')->name('candidate.training.get-fields');

    // Shortlisted Jobs
    Route::resource('/shortlist', 'ShortlistController', ['as' => 'candidate'])->only(['index', 'destroy']);
    
    // Applied Jobs
    Route::get('/applied-jobs', 'JobController@appliedJobs')->name('candidate.job.applied-jobs');
});