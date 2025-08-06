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

Auth::routes(['verify' => true]);

Route::get('/', 'SiteController@index')->name('homepage');

Route::group(['middleware' => ['guest']], function () {
    Route::get('upload-cv', 'GuestCvController@index')->name('upload-cv');
    Route::post('upload-cv/store', 'GuestCvController@store')->name('upload-cv.store');
});

// Blogs
Route::get('/blogs','SiteController@blogs')->name('blogs');
Route::get('/blog/{slug}','SiteController@showBlog')->name('blog.show');

// Category
Route::get('/categories','CategoryController@index')->name('category.index');
// Route::get('/category/{slug}','CategoryController@show')->name('category.show');

Route::get('/jobs', 'JobController@index')->name('job.index');
Route::get('/job/{slug}', 'JobController@show')->name('job.show');

Route::group(['middleware' => ['auth', 'verified']], function(){
    Route::post('/job/toggle-shortlist/{id}', 'JobController@toggleShortlist')->name('job.toggle-shortlist');
    Route::post('/job/apply/{id}', 'JobController@apply')->name('job.apply');
});

Route::get('/company/{employer_id}', 'CompanyController@show')->name('company.show');

Route::group(['middleware' => ['auth', 'verified']], function(){
    Route::get('/dashboard', function(){
        return redirect(\App\Helpers\CommonHelper::getDashboardUrl());
    });
});

// Impersonate
Route::get('/users/{id}/impersonate', 'UserController@impersonate')->name('admin.impersonate');
Route::get('/users/stop', 'UserController@stopImpersonate');

Route::get('/contact-us', 'SiteController@contact')->name('page.contact');
Route::post('/contact-us', 'SiteController@contactSubmission')->name('page.contact.submit');

Route::get('/about-us', ['uses' => 'PageController@aboutUs', 'as' => 'page.about-us']);
Route::get('{slug?}', ['uses' => 'PageController@show', 'as' => 'page.show'])->where('slug', '^(?!.*admin).*$');


Route::post('/newsletter/store', 'NewsletterController@store')->name('newsletter.store');

// Tailwind CSS Test Route
Route::get('/test-tailwind', function () {
    return view('test-tailwind');
})->name('test.tailwind');