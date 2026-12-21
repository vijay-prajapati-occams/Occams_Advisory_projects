<?php

use App\Http\Controllers\Admin\Catalog\AgencyPackageController;
use App\Http\Controllers\Admin\Catalog\CountryController;
use App\Http\Controllers\Admin\Catalog\DestinationController;
use App\Http\Controllers\Admin\Catalog\PackageCategoryController;
use App\Http\Controllers\Admin\Catalog\PackageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Master catalogue (global data shared by every agency website)
|--------------------------------------------------------------------------
| Reads need `catalog.view`, every write needs `catalog.manage` (enforced in the controllers / Form Requests).
*/

// Destination Manager
Route::get('destinations', [DestinationController::class, 'index'])->name('destinations.index');
Route::get('destinations/create', [DestinationController::class, 'create'])->name('destinations.create');
Route::post('destinations', [DestinationController::class, 'store'])->name('destinations.store');
Route::post('destinations/bulk', [DestinationController::class, 'bulk'])->name('destinations.bulk');
Route::get('destinations/{destination}/edit', [DestinationController::class, 'edit'])->whereNumber('destination')->name('destinations.edit');
Route::put('destinations/{destination}', [DestinationController::class, 'update'])->whereNumber('destination')->name('destinations.update');
Route::delete('destinations/{destination}', [DestinationController::class, 'destroy'])->whereNumber('destination')->name('destinations.destroy');

// Countries & regions (part of the Destination Manager)
Route::get('countries', [CountryController::class, 'index'])->name('countries.index');
Route::post('countries', [CountryController::class, 'store'])->name('countries.store');
Route::prefix('countries/{country}')->name('countries.')->whereNumber(['country', 'region'])->group(function (): void {
    Route::put('/', [CountryController::class, 'update'])->name('update');
    Route::delete('/', [CountryController::class, 'destroy'])->name('destroy');
    Route::post('regions', [CountryController::class, 'storeRegion'])->name('regions.store');
    Route::put('regions/{region}', [CountryController::class, 'updateRegion'])->name('regions.update');
    Route::delete('regions/{region}', [CountryController::class, 'destroyRegion'])->name('regions.destroy');
});

// Package Categories
Route::get('categories', [PackageCategoryController::class, 'index'])->name('categories.index');
Route::post('categories', [PackageCategoryController::class, 'store'])->name('categories.store');
Route::put('categories/reorder', [PackageCategoryController::class, 'reorder'])->name('categories.reorder');
Route::put('categories/{category}', [PackageCategoryController::class, 'update'])->whereNumber('category')->name('categories.update');
Route::delete('categories/{category}', [PackageCategoryController::class, 'destroy'])->whereNumber('category')->name('categories.destroy');

// Master Travel Packages
Route::get('packages', [PackageController::class, 'index'])->name('packages.index');
Route::get('packages/create', [PackageController::class, 'create'])->name('packages.create');
Route::get('packages/search', [PackageController::class, 'search'])->name('packages.search');
Route::post('packages', [PackageController::class, 'store'])->name('packages.store');
Route::post('packages/bulk', [PackageController::class, 'bulk'])->name('packages.bulk');
Route::prefix('packages/{package}')->name('packages.')->whereNumber('package')->group(function (): void {
    Route::get('edit', [PackageController::class, 'edit'])->name('edit');
    Route::put('/', [PackageController::class, 'update'])->name('update');
    Route::patch('status', [PackageController::class, 'status'])->name('status');
    Route::post('duplicate', [PackageController::class, 'duplicate'])->name('duplicate');
    Route::delete('/', [PackageController::class, 'destroy'])->name('destroy');
});

// Agency package assignments + per-agency overrides (tenant data; the {agencyPackage} binding is scoped to {agency})
Route::prefix('agencies/{agency}/packages')->name('agencies.packages.')->whereNumber(['agency', 'agencyPackage'])->group(function (): void {
    Route::get('/', [AgencyPackageController::class, 'index'])->name('index');
    Route::get('available', [AgencyPackageController::class, 'available'])->name('available');
    Route::post('/', [AgencyPackageController::class, 'store'])->name('store');
    Route::put('reorder', [AgencyPackageController::class, 'reorder'])->name('reorder');
    Route::patch('{agencyPackage}', [AgencyPackageController::class, 'update'])->name('update');
    Route::put('{agencyPackage}/override', [AgencyPackageController::class, 'override'])->name('override');
    Route::delete('{agencyPackage}/override', [AgencyPackageController::class, 'resetOverride'])->name('override.reset');
    Route::delete('{agencyPackage}', [AgencyPackageController::class, 'destroy'])->name('destroy');
});
