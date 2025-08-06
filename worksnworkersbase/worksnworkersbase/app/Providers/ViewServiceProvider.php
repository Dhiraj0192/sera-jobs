<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Support\ServiceProvider;
use App\Models\Setting;
use App\Models\Shortlist;
use App\Models\Slider;
use Illuminate\Support\Facades\Auth;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        view()->composer([
            'admin.layouts.app',
            'admin.auth.login',
            'frontend.layouts.main',
            'frontend.layouts.inner-page-layout',
            'frontend.layouts.job-layout',
            'frontend.layouts.error',
            'candidate.layouts.main',
            'employer.layouts.main',
            'frontend.job.show'
        ], function ($view) {
            $setting = Setting::where('id', 1)->first();
            $view->with('setting', $setting);
        });

        // Shortlisted jobs
        view()->composer('candidate.layouts.templates.header', function ($view) {
            $shortListedJobs = Shortlist::where('candidate_id', Auth::user()->id)->limit(5)->get();
            $view->with('shortListedJobs', $shortListedJobs);
            $view->with('shortListedJobsCount', $shortListedJobs->count());
        });

        /* view()->composer([
            'frontend.layouts.templates.footer',
        ], function ($view) {
            $footerCategories = Category::where('type', 'job')
                ->withCount('active_jobs')
                ->orderBy('active_jobs_count', 'DESC')
                ->limit(5)
                ->get();

            $view->with('footerCategories', $footerCategories);
        }); */

        view()->composer([
            'frontend.layouts.templates.banner',
        ], function ($view) {
            $sliders = Slider::where('status', 1)->orderBy('order_by', 'ASC')->get();

            $view->with('sliders', $sliders);
        });
    }
}
