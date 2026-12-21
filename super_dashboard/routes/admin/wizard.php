<?php

use App\Http\Controllers\Admin\WizardController;
use Illuminate\Support\Facades\Route;

Route::get('websites/create', [WizardController::class, 'create'])->name('wizard.create');
Route::get('websites/check-address', [WizardController::class, 'checkSlug'])->name('wizard.check-slug');

Route::prefix('websites/drafts/{draft}')->name('wizard.')->whereUuid('draft')->group(function (): void {
    Route::get('/', [WizardController::class, 'edit'])->name('edit');
    Route::put('/', [WizardController::class, 'update'])->name('update');
    Route::delete('/', [WizardController::class, 'destroy'])->name('destroy');
    Route::post('generate', [WizardController::class, 'generate'])->name('generate');
    Route::get('done', [WizardController::class, 'done'])->name('done');
    Route::match(['get', 'post'], 'preview/{path?}', [WizardController::class, 'preview'])->where('path', '.*')->name('preview');
});
