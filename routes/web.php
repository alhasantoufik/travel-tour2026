<?php

use App\Http\Controllers\Admin\CommentController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\SendUsAMessageController;
use App\Http\Controllers\Admin\SubscriberController;
use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::get('/about', [FrontendController::class, 'about'])->name('about');
Route::get('/product', [FrontendController::class, 'product'])->name('product');
Route::get('/product-detail', [FrontendController::class, 'productDetail'])->name('product-detail');
Route::get('/team', [FrontendController::class, 'team'])->name('team');
Route::get('/project', [FrontendController::class, 'project'])->name('project');
Route::get('/project-detail/{id}', [FrontendController::class, 'projectDetail'])->name('project-detail');
Route::get('/review', [FrontendController::class, 'review'])->name('review');
Route::get('/our-shop', [FrontendController::class, 'shop'])->name('shop');
Route::get('/shop-details/{id}', [FrontendController::class,'shopDetail'])->name('shop.detail');
Route::get('/image-gallery', [FrontendController::class, 'imageGallery'])->name('image-gallery');
Route::get('/video-gallery', [FrontendController::class, 'videoGallery'])->name('video-gallery');
Route::get('/blog', [FrontendController::class, 'blog'])->name('blog');
Route::get('/blog-detail/{id}', [FrontendController::class, 'blogDetail'])->name('blog-detail');
Route::get('/career', [FrontendController::class, 'career'])->name('career');
Route::get('/career-detail/{career}', [FrontendController::class, 'careerDetail'])->name('career-detail');
Route::get('/contact', [FrontendController::class, 'contact'])->name('contact');
Route::get('/service', [FrontendController::class, 'service'])->name('service');
Route::get('/service-detail/{id}', [FrontendController::class, 'serviceDetail'])->name('service-detail');
Route::get('/service-item-detail/{id}', [FrontendController::class, 'serviceItemDetail'])->name('serviceItem-detail');
Route::get('/Payment-methods', [FrontendController::class, 'paymentMethod'])->name('payment.method');

Route::get('/messages', [FrontendController::class, 'message'])->name('message');

Route::resource('galleries', GalleryController::class);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/subscribe/index', [SubscriberController::class, 'index'])->name('subscriber.index');
    Route::delete('{id}', [SubscriberController::class, 'destroy'])->name('subscriber.destroy');

    Route::get('/all-comments', [CommentController::class, 'index'])->name('comment.index');
    Route::delete('/comment/{comment}', [CommentController::class, 'destroy'])->name('comment.destroy');

    Route::get('/admin/send-us-messages', [SendUsAMessageController::class, 'index'])->name('sendus.index');
    Route::delete('/admin/send-us-messages/{id}', [SendUsAMessageController::class, 'destroy'])->name('sendus.destroy');
});
Route::post('/comment', [CommentController::class, 'store'])->name('comment.store');
Route::post('/send-us-message', [SendUsAMessageController::class, 'store'])->name('sendus.store');
Route::post('/subscribe-form', [SubscriberController::class, 'subscribe'])->name('subscribe');

require __DIR__ . '/auth.php';
