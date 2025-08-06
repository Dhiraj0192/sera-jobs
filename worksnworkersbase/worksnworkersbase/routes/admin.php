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

Route::get('login', 'Auth\LoginController@showLoginForm')->name('admin.login');
Route::post('login', 'Auth\LoginController@login')->name('admin.login.post');

Route::post('password-change', 'Auth\LoginController@changePassword')->name('admin.changePassword');

Route::group(['middleware' => ['admin']], function () {
	Route::get('/', ['uses' => 'DashboardController@index', 'as' => 'admin']);
    Route::get('dashboard', 'DashboardController@index')->name('admin.dashboard');

    Route::resource('/users', 'UserController', ['as' => 'admin'])->only(['create', 'store', 'edit', 'update']);
    Route::get('/users/{type}', 'UserController@index')->name('admin.users.type');
    Route::get('/users/show/{user}', 'UserController@show')->name('admin.users.show');
    Route::get('/users/{user}/verify-email', 'UserController@verifyEmail')->name('admin.users.verify-email');

    Route::resource('/categories', 'CategoryController', ['as' => 'admin']);
    // Route::get('/categories/selectChild','CategoryController@selectChild')->name('admin.categories.selectChild');

    Route::put('/pages/changeStatus', 'PageController@changeStatus')->name('admin.pages.changeStatus');
    Route::resource('/pages', 'PageController', ['as' => 'admin']);

    // Jobs
    Route::resource('jobs', 'JobController', ['as' => 'admin'])->only(['index', 'show']);
    Route::put('/jobs/changeStatus', 'JobController@changeStatus')->name('admin.jobs.changeStatus');
    Route::put('/jobs/togglePremiumStatus', 'JobController@togglePremiumStatus')->name('admin.jobs.togglePremiumStatus');
    Route::put('/jobs/toggleFeaturedStatus', 'JobController@toggleFeaturedStatus')->name('admin.jobs.toggleFeaturedStatus');

    Route::put('/blogs/changeStatus', 'BlogController@changeStatus')->name('admin.blogs.changeStatus');
    Route::resource('blogs', 'BlogController', ['as' => 'admin']);

    Route::put('/sliders/changeStatus', 'SliderController@changeStatus')->name('admin.sliders.changeStatus');
    Route::resource('sliders', 'SliderController', ['as' => 'admin']);

    // Uploaded CVs
    Route::get('/uploaded-cvs', 'GuestCvController@index')->name('admin.guest-cvs.index');
    Route::patch('/uploaded-cvs/change-status/{guestCv}', 'GuestCvController@changeStatus')->name('admin.guest-cvs.change-status');
    Route::get('/uploaded-cvs/{guestCv}', 'GuestCvController@show')->name('admin.guest-cvs.show');
    Route::delete('/uploaded-cvs/{guestCv}', 'GuestCvController@destroy')->name('admin.guest-cvs.destroy');

    Route::get('/settings', 'SettingController@index')->name('admin.settings.index');
    Route::patch('/settings/update/{setting}', 'SettingController@update')->name('admin.settings.update');

    // Job Applications
    Route::get('job-applications/{job}', 'JobApplicationController@index', ['as' => 'admin'])->name('admin.job-application.index');
    Route::get('job-application/{job_application}', 'JobApplicationController@show', ['as' => 'admin'])->name('admin.job-application.show');
    
    // Newslatter 
    Route::resource('newsletter', 'NewsletterController', ['as' => 'admin']);
    /*

    Route::group(['prefix' => 'sliders'], function () {

        Route::get('/', 'SliderController@index')->name('admin.sliders.index');
        Route::get('/create', 'SliderController@create')->name('admin.sliders.create');
        Route::post('/store', 'SliderController@store')->name('admin.sliders.store');
        Route::get('/{id}/edit', 'SliderController@edit')->name('admin.sliders.edit');
        Route::post('/update', 'SliderController@update')->name('admin.sliders.update');
        Route::get('/{id}/delete', 'SliderController@delete')->name('admin.sliders.delete');

    });

    Route::group(['prefix' => 'settings'], function() {

        Route::get('/', 'SettingController@index')->name('admin.settings.index');
        Route::post('/update', 'SettingController@update')->name('admin.settings.update');

    });

    

    

    

    Route::get('/users', 'UserController@index')->name('admin.users.index');
    Route::get('/users/{type}', 'UserController@index')->name('admin.users.type');
    Route::get('/users/show/{user}', 'UserController@show')->name('admin.users.show');
*/


    // Editor
    Route::post('editor-file-upload', 'FileController@editorFileUpload')->name('editorFile.upload'); 
});
