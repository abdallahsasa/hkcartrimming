<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

// XML Sitemap & robots.txt (kept at root for search engine discovery)
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

$defineRoutes = function () {
    // Public Coming Soon Gate
    Route::get('/coming-soon', function () {
        return view('coming-soon');
    })->name('coming-soon');

    // Page Routes
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
    Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/{slug}', [ProjectController::class, 'show'])->name('projects.show');
    Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');
    
    // Blog Routes
    Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
    Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

    Route::get('/about', function () {
        return view('about');
    })->name('about');
    
    Route::get('/contact', [ContactController::class, 'index'])->name('contact');
    Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
};

// 1. Register default routes without prefix (resolves /about, /contact, etc.)
Route::group([], $defineRoutes);

// 2. Register routes with optional prefix last (resolves /ar/about and handles URL generation defaults)
Route::prefix('{locale?}')->where(['locale' => 'ar|en'])->group($defineRoutes);
