<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ApiNotFoundController;
use App\Http\Controllers\CaseStudyController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FallbackController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LegalPageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PublicMediaController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\WebsitePopupController;
use Illuminate\Support\Facades\Route;

Route::pattern('slug', '[a-z0-9-]+');

Route::get('/', HomeController::class)->name('home');
Route::get('/about', AboutController::class)->name('about');
Route::get('/search', SearchController::class)->middleware('throttle:search')->name('search');


Route::get('/website-popup/current', WebsitePopupController::class)
    ->middleware('throttle:60,1')
    ->name('website-popup.current');

Route::get('/media/{path}', PublicMediaController::class)
    ->where('path', '.*')
    ->name('media.public');

Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/category/{slug}', [ServiceController::class, 'category'])->name('services.category');
Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');

Route::get('/case-studies', [CaseStudyController::class, 'index'])->name('case-studies.index');
Route::get('/case-studies/{slug}', [CaseStudyController::class, 'show'])->name('case-studies.show');

Route::get('/blog', [PostController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [PostController::class, 'show'])->name('blog.show');

Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware(['throttle:contact', 'contact.spam'])
    ->name('contact.store');

Route::get('/privacy-policy', [LegalPageController::class, 'privacy'])->name('privacy');
Route::get('/terms', [LegalPageController::class, 'terms'])->name('terms');
Route::get('/disclaimer', [LegalPageController::class, 'disclaimer'])->name('disclaimer');

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');


// No public administration API is exposed. Unknown API-style requests receive a JSON 404.
Route::any('/api/{any?}', ApiNotFoundController::class)
    ->where('any', '.*')
    ->middleware('throttle:60,1');

Route::fallback(FallbackController::class);
