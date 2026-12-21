<?php

use App\Http\Controllers\Admin\Platform\AnalyticsController;
use App\Http\Controllers\Admin\Platform\AuditLogController;
use App\Http\Controllers\Admin\Platform\DomainController;
use App\Http\Controllers\Admin\Platform\MediaLibraryController;
use App\Http\Controllers\Admin\Platform\ProfileController;
use App\Http\Controllers\Admin\Platform\SettingsController;
use App\Http\Controllers\Admin\Platform\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Platform modules
|--------------------------------------------------------------------------
| Media Library, Domain Manager, Website Analytics, Admin Users, Platform Settings, Audit Logs
| and the signed-in user's own profile. Uploads + the picker API live in routes/admin/core.php.
*/

// Media Library (media.manage)
Route::get('media', [MediaLibraryController::class, 'index'])->name('media.index');
Route::post('media/bulk-delete', [MediaLibraryController::class, 'bulkDestroy'])->name('media.bulk-destroy');
Route::prefix('media/{asset}')->name('media.')->whereNumber('asset')->group(function (): void {
    Route::get('/', [MediaLibraryController::class, 'show'])->name('show');
    Route::put('/', [MediaLibraryController::class, 'update'])->name('update');
    Route::post('crop', [MediaLibraryController::class, 'crop'])->name('crop');
    Route::post('replace', [MediaLibraryController::class, 'replace'])->middleware('throttle:uploads')->name('replace');
    Route::delete('/', [MediaLibraryController::class, 'destroy'])->name('destroy');
});

// Domain Manager (domains.manage): central table + the agency's Domains tab.
Route::get('domains', [DomainController::class, 'index'])->name('domains.index');
Route::prefix('agencies/{agency}')->name('agencies.domains.')->whereNumber(['agency', 'domain'])->group(function (): void {
    Route::get('domains', [DomainController::class, 'agency'])->name('index');
    Route::post('domains', [DomainController::class, 'store'])->name('store');
    Route::put('subdomain', [DomainController::class, 'subdomain'])->name('subdomain');
    Route::post('domains/{domain}/verify', [DomainController::class, 'verify'])->middleware('throttle:30,1')->name('verify');
    Route::post('domains/{domain}/https', [DomainController::class, 'https'])->middleware('throttle:30,1')->name('https');
    Route::post('domains/{domain}/primary', [DomainController::class, 'primary'])->name('primary');
    Route::patch('domains/{domain}/status', [DomainController::class, 'status'])->name('status');
    Route::delete('domains/{domain}', [DomainController::class, 'destroy'])->name('destroy');
});

// Website Analytics (analytics.view)
Route::get('analytics', [AnalyticsController::class, 'index'])->name('analytics.index');

// Admin Users (users.manage)
Route::get('users', [UserController::class, 'index'])->name('users.index');
Route::get('users/create', [UserController::class, 'create'])->name('users.create');
Route::post('users', [UserController::class, 'store'])->name('users.store');
Route::prefix('users/{user}')->name('users.')->whereNumber('user')->group(function (): void {
    Route::get('edit', [UserController::class, 'edit'])->name('edit');
    Route::put('/', [UserController::class, 'update'])->name('update');
    Route::patch('status', [UserController::class, 'status'])->name('status');
    Route::delete('/', [UserController::class, 'destroy'])->name('destroy');
});

// My profile (every signed-in user)
Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
Route::put('profile/password', [ProfileController::class, 'password'])->middleware('throttle:10,1')->name('profile.password');

// Platform Settings (settings.manage)
Route::get('settings', [SettingsController::class, 'edit'])->name('settings.edit');
Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');

// Audit Logs (audit.view) – read-only
Route::get('audit-logs', [AuditLogController::class, 'index'])->name('audit.index');
Route::get('audit-logs/export', [AuditLogController::class, 'export'])->middleware('throttle:20,1')->name('audit.export');
