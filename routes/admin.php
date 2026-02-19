<?php

use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\AdminPanelController;
//use App\Http\Controllers\Admin\FaqController;
//use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\AppointmentController;
use App\Http\Controllers\Admin\BlogController;
//use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\BranchController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CareerController;
use App\Http\Controllers\Admin\ChairMessageController;
use App\Http\Controllers\Admin\CurrencyRateController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FeatureController;
use App\Http\Controllers\Admin\ImageGalleryController;
use App\Http\Controllers\Admin\IndustryProductionController;
//use App\Http\Controllers\Admin\ActivitiesImageController;
use App\Http\Controllers\Admin\JobApplyController;
//use App\Http\Controllers\Admin\ApplicationController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\MdMessageController;
use App\Http\Controllers\Admin\PaymentMethodController;
use App\Http\Controllers\Admin\PricePlanController;
use App\Http\Controllers\Admin\ProjectCategoryController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\ServiceItemController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\SocialIconController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Admin\TopDestinationController;
use App\Http\Controllers\Admin\TypedStringController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VideoGalleryController;
use App\Http\Controllers\Admin\WebsiteSettingController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->middleware('auth')->group(function () {

    // Dashboard
    Route::get('dashboard', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::get('dashboard', [DashboardController::class, 'editorDashboard'])->name('admin.dashboard');
    Route::get('dashboard', [DashboardController::class, 'userDashboard'])->name('admin.dashboard');

    // User Management
    Route::prefix('user')->group(function () {
        Route::get('create', [UserController::class, 'userCreate'])->name('user.create');
        Route::post('store', [UserController::class, 'storeUser'])->name('user.store');
        Route::get('{id}/edit', [UserController::class, 'edit'])->name('edit.user');
        Route::post('{id}/update', [UserController::class, 'updateUser'])->name('update.user');
        Route::get('profile', [UserController::class, 'profile'])->name('user.profile');
        Route::post('profile/{id}/image', [UserController::class, 'profileImageUpdate'])->name('update.profile.image');
        Route::post('password/{id}/change', [UserController::class, 'passwordUpdate'])->name('update.password');
        Route::delete('delete/{id}', [UserController::class, 'destroyUser'])->name('user.destroy');
    });

    // Website Settings
    Route::prefix('website')->group(function () {
        Route::get('setting', [WebsiteSettingController::class, 'websiteSetting'])->name('website_setting');
        Route::post('setting/update', [WebsiteSettingController::class, 'websiteSettingUpdate'])->name('website_setting.update');
        Route::post('footer-info/update', [WebsiteSettingController::class, 'footerInfoSettingUpdate'])->name('website_footer_info.update');

        Route::get('social-icon', [SocialIconController::class, 'socialIcon'])->name('website_social_icon.index');
        Route::post('social-icon/update', [SocialIconController::class, 'socialIconUpdate'])->name('website_social_icon.update');
    });

    // Admin Panel Settings
    Route::prefix('admin-panel')->group(function () {
        Route::get('setting', [AdminPanelController::class, 'adminPanelSetting'])->name('admin_panel_setting');
        Route::post('setting/update', [AdminPanelController::class, 'adminPanelSettingUpdate'])->name('admin_panel_setting.update');
    });

    // Home Page Sections
    Route::prefix('home-page')->group(function () {

        //        // Banner
        //        Route::get('banner', [BannerController::class, 'index'])->name('banner.index');
        //        Route::post('banner/update', [BannerController::class, 'update'])->name('banner.update');

        // Sliders
        Route::prefix('slider')->group(function () {
            Route::get('/', [SliderController::class, 'index'])->name('slider.index');
            Route::get('create', [SliderController::class, 'create'])->name('slider.create');
            Route::post('store', [SliderController::class, 'store'])->name('slider.store');
            Route::get('edit/{id}', [SliderController::class, 'edit'])->name('slider.edit');
            Route::put('update/{id}', [SliderController::class, 'update'])->name('slider.update');
            Route::delete('destroy/{id}', [SliderController::class, 'destroy'])->name('slider.destroy');
        });

        // md's Message
        Route::prefix('md-message')->group(function () {
            Route::get('/', [MdMessageController::class, 'index'])->name('md-message.index');
            Route::get('create', [MdMessageController::class, 'create'])->name('md-message.create');
            Route::post('store', [MdMessageController::class, 'store'])->name('md-message.store');
            Route::get('edit/{id}', [MdMessageController::class, 'edit'])->name('md-message.edit');
            Route::put('update/{id}', [MdMessageController::class, 'update'])->name('md-message.update');
            Route::delete('destroy/{id}', [MdMessageController::class, 'destroy'])->name('md-message.destroy');
        });

        // chair's Message
        Route::prefix('chair-message')->group(function () {
            Route::get('/', [ChairMessageController::class, 'index'])->name('chair-message.index');
            Route::get('create', [ChairMessageController::class, 'create'])->name('chair-message.create');
            Route::post('store', [ChairMessageController::class, 'store'])->name('chair-message.store');
            Route::get('edit/{id}', [ChairMessageController::class, 'edit'])->name('chair-message.edit');
            Route::put('update/{id}', [ChairMessageController::class, 'update'])->name('chair-message.update');
            Route::delete('destroy/{id}', [ChairMessageController::class, 'destroy'])->name('chair-message.destroy');
        });

        // Feature
        Route::prefix('feature')->group(function () {
            Route::get('/', [FeatureController::class, 'index'])->name('feature.index');
            Route::get('create', [FeatureController::class, 'create'])->name('feature.create');
            Route::post('store', [FeatureController::class, 'store'])->name('feature.store');
            Route::get('edit/{id}', [FeatureController::class, 'edit'])->name('feature.edit');
            Route::put('update/{id}', [FeatureController::class, 'update'])->name('feature.update');
            Route::delete('destroy/{id}', [FeatureController::class, 'destroy'])->name('feature.destroy');
        });

        // About
        Route::get('about', [AboutController::class, 'index'])->name('about.index');
        Route::post('about/update', [AboutController::class, 'update'])->name('about.update');

        // Image Gallery
        Route::prefix('image-gallery')->group(function () {
            Route::get('/', [ImageGalleryController::class, 'index'])->name('image-gallery.index');
            Route::get('create', [ImageGalleryController::class, 'create'])->name('image-gallery.create');
            Route::post('store', [ImageGalleryController::class, 'store'])->name('image-gallery.store');
            Route::get('edit/{id}', [ImageGalleryController::class, 'edit'])->name('image-gallery.edit');
            Route::put('update/{id}', [ImageGalleryController::class, 'update'])->name('image-gallery.update');
            Route::delete('destroy/{id}', [ImageGalleryController::class, 'destroy'])->name('image-gallery.destroy');
        });

        // Video Gallery
        Route::prefix('video-gallery')->group(function () {
            Route::get('/', [VideoGalleryController::class, 'index'])->name('video-gallery.index');
            Route::get('create', [VideoGalleryController::class, 'create'])->name('video-gallery.create');
            Route::post('store', [VideoGalleryController::class, 'store'])->name('video-gallery.store');
            Route::get('edit/{id}', [VideoGalleryController::class, 'edit'])->name('video-gallery.edit');
            Route::put('update/{id}', [VideoGalleryController::class, 'update'])->name('video-gallery.update');
            Route::delete('destroy/{id}', [VideoGalleryController::class, 'destroy'])->name('video-gallery.destroy');
        });

        // Location URL
        Route::prefix('location')->group(function () {
            Route::get('/', [LocationController::class, 'index'])->name('location.index');
            Route::get('create', [LocationController::class, 'create'])->name('location.create');
            Route::post('store', [LocationController::class, 'store'])->name('location.store');
            Route::get('edit/{id}', [LocationController::class, 'edit'])->name('location.edit');
            Route::put('update/{id}', [LocationController::class, 'update'])->name('location.update');
            Route::delete('destroy/{id}', [LocationController::class, 'destroy'])->name('location.destroy');
        });

        //        // Activities Image
        //        Route::prefix('activity-image')->group(function () {
        //            Route::get('/', [ActivitiesImageController::class, 'index'])->name('activity-image.index');
        //            Route::get('create', [ActivitiesImageController::class, 'create'])->name('activity-image.create');
        //            Route::post('store', [ActivitiesImageController::class, 'store'])->name('activity-image.store');
        //            Route::get('edit/{id}', [ActivitiesImageController::class, 'edit'])->name('activity-image.edit');
        //            Route::put('update/{id}', [ActivitiesImageController::class, 'update'])->name('activity-image.update');
        //            Route::delete('destroy/{id}', [ActivitiesImageController::class, 'destroy'])->name('activity-image.destroy');
        //        });

        // Reviews
        Route::prefix('review')->group(function () {
            Route::get('/', [ReviewController::class, 'index'])->name('review.index');
            Route::get('create', [ReviewController::class, 'create'])->name('review.create');
            Route::post('store', [ReviewController::class, 'store'])->name('review.store');
            Route::get('edit/{id}', [ReviewController::class, 'edit'])->name('review.edit');
            Route::put('update/{id}', [ReviewController::class, 'update'])->name('review.update');
            Route::delete('destroy/{id}', [ReviewController::class, 'destroy'])->name('review.destroy');
        });

        // Brand
        Route::prefix('brand')->group(function () {
            Route::get('/', [BrandController::class, 'index'])->name('brand.index');
            Route::get('create', [BrandController::class, 'create'])->name('brand.create');
            Route::post('store', [BrandController::class, 'store'])->name('brand.store');
            Route::get('edit/{id}', [BrandController::class, 'edit'])->name('brand.edit');
            Route::put('update/{id}', [BrandController::class, 'update'])->name('brand.update');
            Route::delete('destroy/{id}', [BrandController::class, 'destroy'])->name('brand.destroy');
        });

        // Services
        Route::prefix('service')->group(function () {
            Route::get('/', [ServiceController::class, 'index'])->name('service.index');
            Route::get('create', [ServiceController::class, 'create'])->name('service.create');
            Route::post('store', [ServiceController::class, 'store'])->name('service.store');
            Route::get('edit/{id}', [ServiceController::class, 'edit'])->name('service.edit');
            Route::put('update/{id}', [ServiceController::class, 'update'])->name('service.update');
            Route::delete('destroy/{id}', [ServiceController::class, 'destroy'])->name('service.destroy');
        });

        // Industry Production
        Route::prefix('industry-production')->group(function () {
            Route::get('/', [IndustryProductionController::class, 'index'])->name('industry-production.index');
            Route::get('create', [IndustryProductionController::class, 'create'])->name('industry-production.create');
            Route::post('store', [IndustryProductionController::class, 'store'])->name('industry-production.store');
            Route::get('edit/{id}', [IndustryProductionController::class, 'edit'])->name('industry-production.edit');
            Route::put('{id}', [IndustryProductionController::class, 'update'])->name('industry-production.update');
            Route::delete('{id}', [IndustryProductionController::class, 'destroy'])->name('industry-production.destroy');
        });

        // Team
        Route::prefix('team')->group(function () {
            Route::get('/', [TeamController::class, 'index'])->name('team.index');
            Route::get('create', [TeamController::class, 'create'])->name('team.create');
            Route::get('contact', [TeamController::class, 'contact'])->name('team.contact');
            Route::post('store', [TeamController::class, 'store'])->name('team.store');
            Route::get('edit/{id}', [TeamController::class, 'edit'])->name('team.edit');
            Route::put('update/{id}', [TeamController::class, 'update'])->name('team.update');
            Route::delete('destroy/{id}', [TeamController::class, 'destroy'])->name('team.destroy');
        });

        // Blog
        Route::prefix('blog')->group(function () {
            Route::get('/', [BlogController::class, 'index'])->name('blog.index');
            Route::get('create', [BlogController::class, 'create'])->name('blog.create');
            Route::get('contact', [BlogController::class, 'contact'])->name('blog.contact');
            Route::post('store', [BlogController::class, 'store'])->name('blog.store');
            Route::get('edit/{id}', [BlogController::class, 'edit'])->name('blog.edit');
            Route::put('update/{id}', [BlogController::class, 'update'])->name('blog.update');
            Route::delete('destroy/{id}', [BlogController::class, 'destroy'])->name('blog.destroy');
        });

        //        // Application
        //        Route::prefix('application')->group(function () {
        //            Route::get('/', [ApplicationController::class, 'index'])->name('application.index');
        //            Route::get('create', [ApplicationController::class, 'create'])->name('application.create');
        //            Route::post('store', [ApplicationController::class, 'store'])->name('application.store');
        //            Route::get('edit/{id}', [ApplicationController::class, 'edit'])->name('application.edit');
        //            Route::get('detail/{id}', [ApplicationController::class, 'detail'])->name('application.detail');
        //            Route::put('update/{id}', [ApplicationController::class, 'update'])->name('application.update');
        //            Route::delete('destroy/{id}', [ApplicationController::class, 'destroy'])->name('application.destroy');
        //            Route::get('print/{id}', [ApplicationController::class, 'printAplication'])->name('application.print');
        //
        //            Route::get('/booking/complete/{application}', [ApplicationController::class, 'completeApplication'])->name('application.complete');
        //        });

        //        // FAQs
        //        Route::resource('faq', FaqController::class);

    });


    Route::resource('top-destinations', TopDestinationController::class);

    Route::resource('payment-methods', PaymentMethodController::class);
    // Branch
    Route::resource('branch', BranchController::class);

    // Career
    Route::resource('career', CareerController::class);

    // Job Apply
    Route::resource('job-apply', JobApplyController::class)->except(['store']);

    // Service Item
    Route::resource('service-item', ServiceItemController::class);

    // Appointment
    Route::resource('appointment', AppointmentController::class)->except(['store']);

    // Price Plan
    Route::resource('price-plan', PricePlanController::class);

    // Project Categories
    Route::prefix('category')->group(function () {
        Route::get('/', [ProjectCategoryController::class, 'index'])->name('category.index');
        Route::post('store', [ProjectCategoryController::class, 'store'])->name('category.store');
        Route::put('{id}', [ProjectCategoryController::class, 'update'])->name('category.update');
        Route::delete('{id}', [ProjectCategoryController::class, 'destroy'])->name('category.destroy');
    });

    // Typed Text
    Route::prefix('typed-text')->group(function () {
        Route::get('/', [TypedStringController::class, 'index'])->name('typed-text.index');
        Route::get('create', [TypedStringController::class, 'create'])->name('typed-text.create');
        Route::post('store', [TypedStringController::class, 'store'])->name('typed-text.store');
        Route::get('edit/{id}', [TypedStringController::class, 'edit'])->name('typed-text.edit');
        Route::put('{id}', [TypedStringController::class, 'update'])->name('typed-text.update');
        Route::delete('{id}', [TypedStringController::class, 'destroy'])->name('typed-text.destroy');
    });

    // Project
    Route::prefix('project')->group(function () {
        Route::get('/', [ProjectController::class, 'index'])->name('project.index');
        Route::get('create', [ProjectController::class, 'create'])->name('project.create');
        Route::post('store', [ProjectController::class, 'store'])->name('project.store');
        Route::get('edit/{id}', [ProjectController::class, 'edit'])->name('project.edit');
        Route::put('{project_slug}', [ProjectController::class, 'update'])->name('project.update');
        Route::delete('{project_slug}', [ProjectController::class, 'destroy'])->name('project.destroy');
    });
});

Route::get('/currency-rate', [CurrencyRateController::class, 'index'])->name('currency.index');
Route::get('/currency-rate/fetch', [CurrencyRateController::class, 'fetchRates'])->name('currency.fetch');
Route::post('/currency-rate/convert', [CurrencyRateController::class, 'convert'])->name('currency.convert');


Route::post('/appointment', [AppointmentController::class, 'store'])
    ->name('appointment.store');

Route::post('/job-apply', [JobApplyController::class, 'store'])->name('job-apply.store');
