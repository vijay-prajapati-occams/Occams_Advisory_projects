<?php

use App\Http\Controllers\Admin\Content\MenuController;
use App\Http\Controllers\Admin\Content\PageBuilderController;
use App\Http\Controllers\Admin\Content\PageController;
use App\Http\Controllers\Admin\Content\PageSectionController;
use App\Http\Controllers\Admin\Content\SeoController;
use Illuminate\Support\Facades\Route;

/*
| Website content of one agency: Homepage Builder, Page Manager, navigation menus and SEO Manager.
| {page} is resolved through the agency and {section} through the page (scoped bindings), so a
| record of another agency is a 404 before any controller code runs.
*/
Route::prefix('agencies/{agency}')->name('agencies.')->whereNumber(['agency', 'page', 'section'])->group(function (): void {
    // Homepage Builder (the page builder opened on the agency's homepage).
    Route::get('builder', [PageBuilderController::class, 'home'])->name('builder.home');

    // Website Page Manager.
    Route::get('pages', [PageController::class, 'index'])->name('pages.index');
    Route::post('pages', [PageController::class, 'store'])->name('pages.store');
    Route::put('pages/{page}', [PageController::class, 'update'])->name('pages.update');
    Route::delete('pages/{page}', [PageController::class, 'destroy'])->name('pages.destroy');
    Route::post('pages/{page}/publish', [PageController::class, 'publish'])->name('pages.publish');
    Route::post('pages/{page}/unpublish', [PageController::class, 'unpublish'])->name('pages.unpublish');
    Route::post('pages/{page}/discard', [PageController::class, 'discard'])->name('pages.discard');
    Route::post('pages/{page}/duplicate', [PageController::class, 'duplicate'])->name('pages.duplicate');

    // Page builder + its JSON section endpoints (draft only).
    Route::get('pages/{page}/builder', [PageBuilderController::class, 'show'])->name('pages.builder');
    Route::post('pages/{page}/sections', [PageSectionController::class, 'store'])->name('pages.sections.store');
    Route::put('pages/{page}/sections/reorder', [PageSectionController::class, 'reorder'])->name('pages.sections.reorder');
    Route::put('pages/{page}/sections/{section}', [PageSectionController::class, 'update'])->name('pages.sections.update');
    Route::patch('pages/{page}/sections/{section}', [PageSectionController::class, 'settings'])->name('pages.sections.settings');
    Route::post('pages/{page}/sections/{section}/duplicate', [PageSectionController::class, 'duplicate'])->name('pages.sections.duplicate');
    Route::delete('pages/{page}/sections/{section}', [PageSectionController::class, 'destroy'])->name('pages.sections.destroy');

    // Navigation menus.
    Route::get('menus', [MenuController::class, 'index'])->name('menus.index');
    Route::put('menus/{location}', [MenuController::class, 'update'])->name('menus.update');

    // SEO Manager.
    Route::get('seo', [SeoController::class, 'edit'])->name('seo.edit');
    Route::put('seo', [SeoController::class, 'update'])->name('seo.update');
    Route::patch('seo/pages/{page}', [SeoController::class, 'updatePage'])->name('seo.pages.update');
});
