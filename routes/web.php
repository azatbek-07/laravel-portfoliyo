<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ResumeController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

// Language switcher
Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['uz', 'kaa', 'ru', 'en'], true)) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('lang.switch');

// Home page
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/about', [AboutController::class, 'index'])->name('about');

Route::get('/projects', [ProjectController::class, 'index'])->name('projects');
Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');

Route::get('/services', [ServiceController::class, 'index'])->name('services');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/feed.xml', [BlogController::class, 'feed'])->name('blog.feed');
Route::get('/blog/{post}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact/send', [ContactController::class, 'send'])->middleware('throttle:5,1')->name('contact.send');

Route::get('/resume.pdf', ResumeController::class)->middleware('throttle:20,1')->name('resume');

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

// Admin panel
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [Admin\AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [Admin\AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.attempt');

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/', Admin\DashboardController::class)->name('dashboard');
        Route::get('/analytics', Admin\AnalyticsController::class)->name('analytics');

        Route::resource('projects', Admin\ProjectController::class)->except('show');

        Route::post('posts/preview', [Admin\PostController::class, 'preview'])->name('posts.preview');
        Route::post('posts/upload', [Admin\PostController::class, 'upload'])->name('posts.upload');
        Route::resource('posts', Admin\PostController::class)->except('show');

        Route::resource('timeline', Admin\TimelineController::class)->except('show')->parameters(['timeline' => 'item']);
        Route::resource('testimonials', Admin\TestimonialController::class)->except('show');

        Route::resource('messages', Admin\MessageController::class)->only(['index', 'show', 'destroy']);
    });
});
