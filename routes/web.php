<?php

use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\HealthArticleController as AdminHealthArticleController;
use App\Http\Controllers\Admin\HealthServiceController as AdminHealthServiceController;
use App\Http\Controllers\Admin\HeroSlideController as AdminHeroSlideController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

// Public Portal Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [PageController::class, 'profile'])->name('profile');
Route::get('/layanan', [ServiceController::class, 'index'])->name('services.index');
Route::get('/layanan/{healthService:slug}', [ServiceController::class, 'show'])->name('services.show');
Route::get('/artikel', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/artikel/{slug}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/fasilitas', [FacilityController::class, 'index'])->name('facilities.index');
Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/pengumuman/{slug}', [AnnouncementController::class, 'show'])->name('announcements.show');
Route::get('/kontak', [PageController::class, 'contact'])->name('contact');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate'])->name('login.attempt');
});
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// Admin & Editor Dashboard Routes
Route::middleware(['auth', 'role:admin,editor'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Content Management (Admin & Editor)
        Route::resource('layanan', AdminHealthServiceController::class)
            ->parameters(['layanan' => 'healthService'])
            ->names('services');

        Route::resource('artikel', AdminHealthArticleController::class)
            ->parameters(['artikel' => 'healthArticle'])
            ->names('articles');

        Route::resource('pengumuman', AdminAnnouncementController::class)
            ->parameters(['pengumuman' => 'announcement'])
            ->names('announcements');

        Route::resource('fasilitas', AdminFacilityController::class)
            ->parameters(['fasilitas' => 'facility'])
            ->names('facilities');

        // Own Profile (Admin & Editor)
        Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

        // Admin-Only System Management (Editor receives HTTP 403 Forbidden)
        Route::middleware('role:admin')->group(function () {
            Route::resource('hero-slides', AdminHeroSlideController::class)
                ->parameters(['hero-slides' => 'heroSlide'])
                ->names('hero-slides')
                ->except(['show']);

            Route::get('/media', [MediaController::class, 'index'])->name('media.index');
            Route::delete('/media', [MediaController::class, 'destroy'])->name('media.destroy');

            Route::resource('users', AdminUserController::class)
                ->parameters(['users' => 'user'])
                ->names('users')
                ->except(['show']);
        });
    });
