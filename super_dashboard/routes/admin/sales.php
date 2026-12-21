<?php

use App\Http\Controllers\Admin\Sales\InquiryController;
use App\Http\Controllers\Admin\Sales\LeadController;
use App\Http\Controllers\Admin\Sales\QuotationController;
use App\Http\Controllers\Admin\Sales\QuotationDocumentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Sales: inquiries, lead management, quotation builder
|--------------------------------------------------------------------------
| These records are tenant-owned but listed across agencies, so the routes are not nested under
| /agencies/{agency}. Isolation is enforced in the controllers instead: lists use ->visibleTo($user)
| and every single-record action authorises against the record's own agency (SalesController).
*/

// --- Inquiries (leads.view / leads.manage) ---------------------------------------------------------
Route::get('inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
Route::post('inquiries/bulk', [InquiryController::class, 'bulk'])->name('inquiries.bulk');
Route::prefix('inquiries/{inquiry}')->name('inquiries.')->whereNumber('inquiry')->group(function (): void {
    Route::get('/', [InquiryController::class, 'show'])->name('show');
    Route::patch('read', [InquiryController::class, 'read'])->name('read');
    Route::delete('/', [InquiryController::class, 'destroy'])->name('destroy');
});

// --- Lead management (leads.view / leads.manage / leads.export) ------------------------------------
Route::get('leads', [LeadController::class, 'index'])->name('leads.index');
Route::get('leads/export', [LeadController::class, 'export'])->name('leads.export');
Route::post('leads/bulk', [LeadController::class, 'bulk'])->name('leads.bulk');
Route::prefix('leads/{lead}')->name('leads.')->whereNumber('lead')->group(function (): void {
    Route::get('/', [LeadController::class, 'show'])->name('show');
    Route::patch('status', [LeadController::class, 'status'])->name('status');
    Route::patch('assign', [LeadController::class, 'assign'])->name('assign');
    Route::post('notes', [LeadController::class, 'storeNote'])->name('notes.store');
    Route::delete('notes/{note}', [LeadController::class, 'destroyNote'])->whereNumber('note')->name('notes.destroy');
});

// --- Quotation builder (quotations.manage) ---------------------------------------------------------
Route::get('quotations', [QuotationController::class, 'index'])->name('quotations.index');
Route::get('quotations/create', [QuotationController::class, 'create'])->name('quotations.create');
Route::post('quotations', [QuotationController::class, 'store'])->name('quotations.store');
Route::get('quotations/packages', [QuotationController::class, 'packages'])->name('quotations.packages');
Route::get('quotations/prefill', [QuotationController::class, 'prefill'])->name('quotations.prefill');
Route::prefix('quotations/{quotation}')->name('quotations.')->whereNumber('quotation')->group(function (): void {
    Route::get('/', [QuotationController::class, 'show'])->name('show');
    Route::get('edit', [QuotationController::class, 'edit'])->name('edit');
    Route::put('/', [QuotationController::class, 'update'])->name('update');
    Route::delete('/', [QuotationController::class, 'destroy'])->name('destroy');
    Route::post('sent', [QuotationController::class, 'markSent'])->name('sent');
    Route::post('revise', [QuotationController::class, 'revise'])->name('revise');
    Route::patch('status', [QuotationController::class, 'status'])->name('status');

    Route::get('preview', [QuotationDocumentController::class, 'preview'])->name('preview');
    Route::get('pdf', [QuotationDocumentController::class, 'pdf'])->name('pdf');
    Route::post('email', [QuotationDocumentController::class, 'email'])->middleware('throttle:20,1')->name('email');
});
