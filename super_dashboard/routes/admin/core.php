<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MediaApiController;
use App\Http\Controllers\Admin\WorkspaceController;
use Illuminate\Support\Facades\Route;

Route::get('/', DashboardController::class)->name('dashboard');

// Per-agency tool launcher + global agency search.
Route::get('go/{tool}', [WorkspaceController::class, 'go'])->name('go');
Route::get('search/agencies', [WorkspaceController::class, 'search'])->name('agencies.search');

// Media picker API (JSON).
Route::get('media-api', [MediaApiController::class, 'browse'])->name('media.browse');
Route::post('media-api', [MediaApiController::class, 'store'])->middleware('throttle:uploads')->name('media.upload');
