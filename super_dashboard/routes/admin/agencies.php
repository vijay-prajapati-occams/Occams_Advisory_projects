<?php

use App\Http\Controllers\Admin\AgencyController;
use App\Http\Controllers\Admin\AgencyPreviewController;
use App\Http\Controllers\Admin\AgencyToolsController;
use App\Http\Controllers\Admin\BrandingController;
use App\Http\Controllers\Admin\ThemeController;
use Illuminate\Support\Facades\Route;

Route::get('agencies', [AgencyController::class, 'index'])->name('agencies.index');
Route::post('agencies/bulk', [AgencyController::class, 'bulk'])->name('agencies.bulk');

// Bulk creation from a validated CSV.
Route::get('agencies/import', [AgencyToolsController::class, 'import'])->name('agencies.import');
Route::get('agencies/import/template', [AgencyToolsController::class, 'template'])->name('agencies.import.template');
Route::post('agencies/import', [AgencyToolsController::class, 'upload'])->name('agencies.import.upload');
Route::post('agencies/import/{import}/run', [AgencyToolsController::class, 'run'])->whereNumber('import')->name('agencies.import.run');

// Website Theme Library + colour presets.
Route::get('themes', [ThemeController::class, 'index'])->name('themes.index');
Route::patch('themes/{theme}/toggle', [ThemeController::class, 'toggle'])->name('themes.toggle');
Route::post('theme-presets', [ThemeController::class, 'storePreset'])->name('themes.presets.store');
Route::put('theme-presets/{preset}', [ThemeController::class, 'updatePreset'])->name('themes.presets.update');
Route::delete('theme-presets/{preset}', [ThemeController::class, 'destroyPreset'])->name('themes.presets.destroy');

Route::prefix('agencies/{agency}')->name('agencies.')->whereNumber('agency')->group(function (): void {
    Route::get('/', [AgencyController::class, 'show'])->name('show');
    Route::get('edit', [AgencyController::class, 'edit'])->name('edit');
    Route::put('/', [AgencyController::class, 'update'])->name('update');
    Route::patch('status', [AgencyController::class, 'status'])->name('status');
    Route::post('preview-token', [AgencyController::class, 'regeneratePreviewToken'])->name('preview-token');
    Route::delete('/', [AgencyController::class, 'destroy'])->name('destroy');

    // Clone this website.
    Route::get('clone', [AgencyToolsController::class, 'cloneForm'])->name('clone');
    Route::post('clone', [AgencyToolsController::class, 'clone'])->name('clone.store');

    // Branding Manager + theme switching.
    Route::get('branding', [BrandingController::class, 'edit'])->name('branding.edit');
    Route::put('branding', [BrandingController::class, 'update'])->name('branding.update');
    Route::put('theme', [BrandingController::class, 'switchTheme'])->name('branding.theme');

    // Live preview of the real website inside the dashboard.
    Route::post('preview/inquiry', [AgencyPreviewController::class, 'inquiry'])->name('preview.inquiry');
    Route::get('preview/{path?}', [AgencyPreviewController::class, 'show'])->where('path', '.*')->name('preview');
});
