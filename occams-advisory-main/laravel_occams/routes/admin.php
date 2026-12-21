<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\EventCategoryController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\InsightCategoryController;
use App\Http\Controllers\Admin\InsightController;
use App\Http\Controllers\Admin\PodcastCategoryController;
use App\Http\Controllers\Admin\PodcastController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AuthorController;
use App\Http\Controllers\Admin\TeamGroupController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\BlogpostCategoryController;
use App\Http\Controllers\Admin\BlogpostsController;
use App\Http\Controllers\Admin\BlogAuthorsController;
use App\Http\Controllers\Admin\CaseStudyAuthorController;
use App\Http\Controllers\Admin\CaseStudyCategoryController;
use App\Http\Controllers\Admin\CaseStudyController;
use App\Http\Controllers\Admin\LeadController;
use App\Http\Controllers\Admin\AdminSearchController;
use App\Http\Controllers\Admin\CkeditorController;


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::get('admin/login', [AdminController::class, 'showLoginForm'])->name('admin.login');
Route::post('admin/login', [AdminController::class, 'login'])->name('admin.login.submit');

Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/logout', [AdminController::class, 'logout'])->name('logout');
    Route::post('/ckeditor/upload', [CkeditorController::class, 'upload'])->name('ckeditor.upload');
    Route::get('/search', AdminSearchController::class)->name('search');
    Route::get('/leads/export', [LeadController::class, 'export'])->middleware('can:view-leads')->name('leads.export');
    Route::patch('/leads/{lead}/assign', [LeadController::class, 'assign'])->middleware('can:assign-leads')->name('leads.assign');
    Route::patch('/leads/{lead}/status', [LeadController::class, 'updateStatus'])->middleware('can:update-lead-status,lead')->name('leads.update-status');
    Route::delete('/leads/delete/{lead}', [LeadController::class, 'destroy'])->middleware('can:delete-leads')->name('leads.destroy');
    Route::get('/leads/{lead}', [LeadController::class, 'show'])->middleware('can:view-leads')->name('leads.show');
    Route::get('/leads', [LeadController::class, 'index'])->middleware('can:view-leads')->name('leads.index');
    Route::resource('/podcast-categories', PodcastCategoryController::class);
    Route::resource('/insight-categories', InsightCategoryController::class);
    Route::patch('/podcasts/update-status/{id}', [PodcastController::class, 'updateStatus']);
    Route::resource('/podcasts', PodcastController::class);
    Route::put('/insights/insight-images', [InsightController::class, 'updateInsightImages'])->name('insight-images.update');
    Route::patch('/insights/update-access/{id}', [InsightController::class, 'updateAccess']);
    Route::patch('/insights/update-status/{id}', [InsightController::class, 'updateStatus']);
    Route::resource('/insights', InsightController::class);
    Route::patch('/users/update-status/{id}', [UserController::class, 'updateStatus']);
    Route::get('/users/export', [UserController::class, 'exportUsers']);
    Route::resource('/users', UserController::class);
    Route::resource('/admin-users', AdminUserController::class);
    Route::put('/events/events-images', [EventController::class, 'updateEventImages'])->name('event-images.update');
    Route::resource('/events', EventController::class);
    Route::resource('/event-categories', EventCategoryController::class);
    Route::put('/authors/publication-image-sequence', [AuthorController::class, 'updatePublicationImgSequence']);
    Route::delete('/authors/publication-image/{id}', [AuthorController::class, 'destroyAuthorPublicationImage']);
    Route::patch('/authors/update-status/{id}', [AuthorController::class, 'updateStatus'])->name('authors.update-status');
    Route::resource('/authors', AuthorController::class);
    Route::patch('/team-groups/update-authors', [TeamGroupController::class, 'updateAuthors']);
    Route::resource('/team-groups', TeamGroupController::class);
    Route::get('/create-roles', [AdminController::class, 'createRoles']);
    Route::resource('/blogpost-categories', BlogpostCategoryController::class);
    Route::get('/blogpost/export', [BlogpostsController::class, 'export'])->name('blogpost.export');
    Route::patch('/blogpost/update-status/{id}', [BlogpostsController::class, 'updateStatus'])->name('blogpost.update-status');
    Route::resource('/blogpost', BlogpostsController::class);
    Route::resource('/blog-author', BlogAuthorsController::class);
    Route::resource('/case-study-categories', CaseStudyCategoryController::class)->except(['show']);
    Route::resource('/case-study-authors', CaseStudyAuthorController::class)->except(['show']);
    Route::get('/case-studies/export', [CaseStudyController::class, 'export'])->name('case-studies.export');
    Route::patch('/case-studies/update-status/{id}', [CaseStudyController::class, 'updateStatus'])->name('case-studies.update-status');
    Route::resource('/case-studies', CaseStudyController::class)->except(['show']);
    // Admin Blog
    Route::resource('/blog', BlogController::class);
});
