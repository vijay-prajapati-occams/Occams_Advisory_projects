<?php


use App\Http\Controllers\TeamController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\InsightController;
use App\Http\Controllers\PodcastController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BlogpostController;
use App\Http\Controllers\CaseStudyController;
use App\Http\Controllers\ChecklistController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

/*Route::get('/', function () {
    return view('layouts.admin_layout2');
});*/

Route::get('/sitemap.xml', SitemapController::class);

Route::view('/contact', 'web.contact');
Route::view('/employee-retention-tax-credits', 'web.employee-retention-tax-credits');
Route::view('/research-and-development', 'web.research-and-development');
// Route::view('/erc', 'web.erc');
// Route::view('/erc-2', 'web.erc-2');
// Route::view('/erc_5', 'web.erc-5');
// Route::view('/erc_6', 'web.erc-6');
// Route::view('/employee-retention-credit', 'web.employee-retention-credit');
// Route::view('/artofliving-sponsor', 'web.artofliving-sponsor');
// Route::view('/qualify-for-employee-retention-credit', 'web.qualify-for-employee-retention-credit');
// Route::view('/qualify-for-employee-retention-credit-7b', 'web.qualify-for-employee-retention-credit-7b');
// Route::view('/newly-extended-employee-retention-credit', 'web.newly-extended-employee-retention-credit');
// Route::view('/erc-partner-referral-program-occams-advisory', 'web.erc-partner-referral-program-occams-advisory');
// Route::view('/qualify-for-employee-retention-credit-7c', 'web.qualify-for-employee-retention-credit-7c');
// Route::view('/employee-retention-tax-credit-2023', 'web.employee-retention-tax-credit-2023');
// Route::view('/small-business-association-michigan', 'web.small-business-association-michigan');
Route::view('/schedule-a-free-consultation', 'web.schedule-a-free-consultation');
// Route::view('/erc-webinar', 'web.erc-webinar');

Route::view('/about', 'web.about');
Route::view('/structuring-incorporation-accounting-advisory', 'web.structuring-incorporation-accounting-advisory');
// Route::get('/podcasts', [PodcastController::class, 'index']);
Route::get('/podcasts', [PodcastController::class, 'v1Index']);
Route::get('/podcasts/{slug}', [PodcastController::class, 'show']);
Route::post('/podcasts/{id}/play', [PodcastController::class, 'podcastCount']);
Route::get('/insights', [InsightController::class, 'index']);
Route::get('/insights/{slug}', [InsightController::class, 'show']);
Route::get('/events', [EventController::class, 'index']);
Route::get('/events/{slug}', [EventController::class, 'show']);
Route::get('/our-team', [TeamController::class, 'index']);
Route::get('/teams/{slug}', [TeamController::class, 'show']);
Route::get('/our-team/{teamGroupSlug}', [TeamController::class, 'showTeamGroup']);

// web blog
Route::get('/test-blog', [BlogController::class, 'index']);
Route::get('/test-blog/{slug}', [BlogController::class, 'show']);



/*
|--------------------------------------------------------------------------
| Form Submit
|--------------------------------------------------------------------------
*/

Route::post('contact', [FormController::class, 'postContactForm']);
// Route::post('erc', [FormController::class, 'postErcForm']);
Route::post('download-erc-brochure', [FormController::class, 'downloadErcBrochure']);
Route::post('download-rnd-brochure', [FormController::class, 'downloadRndBrochure']);
Route::post('erc-qualify', [FormController::class, 'ercQualilfy']);
Route::post('newly-extended-erc', [FormController::class, 'newlyExtendedErc']);
Route::post('erc-partner-program', [FormController::class, 'ercPartnerProgram']);
Route::post('small-business', [FormController::class, 'smallBusiness']);
Route::post('exit-popup', [FormController::class, 'exitPopup']);
Route::post('research-and-development', [FormController::class, 'researchAndDevelopment']);
Route::post('tarrif-refund', [FormController::class, 'tarrifRefund']);
Route::post('erc-tax', [FormController::class, 'ercTax']);
Route::post('erc-5-6', [FormController::class, 'erc56']);
Route::post('audit-tax', [FormController::class, 'auditTax']);
Route::post('eor', [FormController::class, 'postEorForm']);
// Route::post('checklist', [FormController::class, 'checklist']);

// The route your AJAX posts to
// Route::post('/checklist', [ChecklistController::class, 'store']);

// The Secret URL to view the list
// Route::get('/view-checklist-leads', [ChecklistController::class, 'index']);

// 1. Handle Form Submit (Save DB + Send Email)
Route::post('/checklist', [ChecklistController::class, 'store']);

// 2. View Admin Panel
Route::get('/view-checklist-leads', [ChecklistController::class, 'index']);

// 3. Export Excel
Route::get('/checklist-export', [ChecklistController::class, 'exportData']);

/*
|--------------------------------------------------------------------------
| Login Required
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::view('/change-password', 'profile.change-password');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/ashfaq.php';
require __DIR__ . '/vijay.php';
require __DIR__ . '/sairaj.php';
require __DIR__ . '/admin.php';
require __DIR__ . '/auth.php';

//Blogs
Route::get('/case-studies', [CaseStudyController::class, 'index'])->name('case-study.index');
Route::get('/fetch-case-studies', [CaseStudyController::class, 'fetch'])->name('case-study.fetch');
Route::get('/case-studies/load-more', [CaseStudyController::class, 'loadMore'])->name('case-study.loadMore');
Route::post('/case-studies/{id}/like', [CaseStudyController::class, 'like'])->name('case-study.like');
Route::get('/case-studies/{caseStudy:slug}', [CaseStudyController::class, 'show'])->name('case-study.show');
Route::get('/case-study', fn () => redirect('/case-studies', 301));
Route::get('/case-study/{slug}', fn ($slug) => redirect('/case-studies/' . $slug, 301));

Route::get('/blog', [BlogpostController::class, 'blogs'])->name('blogs.index');
Route::get('/blog/press-release', [BlogpostController::class, 'pressreleases'])->name('blogs.press');
Route::get('/blog/media-mentions', [BlogpostController::class, 'mediamentions'])->name('blogs.media');
Route::get('/blog/{post:slug}', [BlogpostController::class, 'show'])->name('blog.show');
Route::get('/blog/{category:slug}', [BlogpostController::class, 'index'])->name('blogposts');
Route::get('/fetch-blogposts', [BlogpostController::class, 'fetchPosts'])->name('fetch.blogposts');
Route::get('/fetch-blogpostswiththumb', [BlogpostController::class, 'fetchPostswiththumb'])->name('fetch.fetchPostswiththumb');
Route::get('/blogs-archive/', [BlogpostController::class, 'archive'])->name('blogs.archive');
Route::get('/{category-slug}/fetch-blogposts-year', [BlogpostController::class, 'fetchPostsYear'])->name('fetch.blogposts.year');
Route::get('/{category:slug}/posts/year', [BlogPostController::class, 'fetchByYear'])->name('fetch.blogposts.year2');
Route::get('/blogposts/{category:slug}/load-more', [BlogPostController::class, 'loadMore'])->name('blogposts.loadMore');
Route::get('/{category:slug}/posts/year', [BlogPostController::class, 'fetchByYear'])->name('fetch.blogposts.year2');
Route::get('/blog/{category:slug}/posts/year', [BlogPostController::class, 'fetchPostsYearLoadmore'])->name('blogposts.loadmore.year');
Route::post('/blog/{id}/like', [BlogPostController::class, 'like'])->name('blog.like');

// Route::get('/{category:slug}/load-more', [BlogpostController::class, 'loadMore'])->name('blogposts.loadMore');
