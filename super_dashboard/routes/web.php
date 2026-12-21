<?php

use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Site\InquiryController;
use App\Http\Controllers\Site\PackageController;
use App\Http\Controllers\Site\PageController;
use App\Http\Controllers\Site\SeoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Central domain – authentication + Super Admin dashboard
|--------------------------------------------------------------------------
| The "central" middleware group 404s these routes on every agency hostname.
*/
Route::middleware('central')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('login', [LoginController::class, 'create'])->name('login');
        Route::post('login', [LoginController::class, 'store'])->middleware('throttle:login')->name('login.store');
    });

    Route::post('logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

    Route::prefix('admin')->name('admin.')->middleware(['auth', 'active'])->group(base_path('routes/admin.php'));
});

/*
|--------------------------------------------------------------------------
| Agency websites – resolved from the request hostname
|--------------------------------------------------------------------------
| One route set serves every tenant. The "tenant" group resolves the agency,
| enforces its publication status and boots brand, theme and navigation.
*/
Route::middleware('tenant')->name('site.')->group(function (): void {
    Route::get('/', [PageController::class, 'home'])->name('home');
    Route::get('packages', [PackageController::class, 'index'])->name('packages.index');
    Route::get('packages/{slug}', [PackageController::class, 'show'])->where('slug', '[a-z0-9-]+')->name('packages.show');
    Route::post('inquiry', [InquiryController::class, 'store'])->middleware('throttle:inquiries')->name('inquiry.store');
    Route::get('sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
    Route::get('robots.txt', [SeoController::class, 'robots'])->name('robots');
    Route::get('{slug}', [PageController::class, 'show'])->where('slug', '[a-z0-9][a-z0-9-]*')->name('page');
});
