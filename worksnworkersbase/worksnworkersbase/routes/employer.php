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

Route::group(['middleware' => ['impersonate', 'employer', 'verified']], function () {
    Route::get('/dashboard', 'DashboardController@index')->name('employer.dashboard');

    Route::get('/profile', 'ProfileController@index')->name('employer.profile.index');
    Route::get('/profile/edit', 'ProfileController@edit')->name('employer.profile.edit');
    Route::patch('/profile/update', 'ProfileController@update')->name('employer.profile.update');
    Route::delete('/profile/remove-profile-picture', 'ProfileController@remove_profile_picture')->name('employer.profile.remove-profile-picture');
    // Route::resource('/profile', 'ProfileController', ['as' => 'employer'])->only(['index', 'edit', 'update']);

    // Jobs
    Route::resource('/jobs', 'JobController', ['as' => 'employer']);
    Route::patch('/jobs/close/{job}', 'JobController@close')->name('employer.jobs.close');
    Route::get('/jobs/{job}/applications', 'JobController@applications')->name('employer.jobs.applications');
    Route::get('/jobs/job-application/{jobApplication}', 'JobController@application')->name('employer.jobs.job-application');
    Route::patch('/jobs/job-application/{jobApplication}', 'JobController@updateApplication')->name('employer.jobs.job-application.update');

    // WorkExperience
    // Route::resource('/work-experience', 'WorkExperienceController', ['as' => 'employer'])->only(['create', 'store', 'edit', 'update', 'destroy']);

    // Skill
    // Route::resource('/skill', 'SkillController', ['as' => 'employer'])->only(['create', 'store', 'edit', 'update', 'destroy']);
});