<?php

namespace App\Providers;

use App\Models\Blog;
use App\Models\Service;
use App\Models\WebsiteSetting;
use App\Models\WebsiteSocialIcon;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Session;
use App\Models\Visitor;
use Illuminate\Support\Facades\Request;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application rooms.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application rooms.
     */
    public function boot(): void
    {
        view()->composer('*', function () {
            if (!Session::has('visitor_logged')) {
                Visitor::create([
                    'ip_address' => Request::ip(),
                    'user_agent' => Request::header('User-Agent'),
                ]);
                Session::put('visitor_logged', true);
            }
        });

        View::composer('*', function ($view) {
            $view->with('websiteSettings', WebsiteSetting::first());
        });
        View::composer('*', function ($view) {
            $view->with('websiteIcons', WebsiteSocialIcon::first());
        });

        Toastr::useVite();

        View::share('website_setting', WebsiteSetting::first());
        View::share('website_social_icons', WebsiteSocialIcon::first());
        View::share('services', Service::latest()->get());
    }
}
