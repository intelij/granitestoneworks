<?php

use App\Http\Controllers\Admin\PortfolioProjectController as AdminPortfolioProjectController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\QuoteRequestController as AdminQuoteRequestController;
use App\Http\Controllers\Admin\StoneController as AdminStoneController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\QuoteRequestController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\StoneController;
use App\Http\Controllers\Teams\TeamInvitationController;
use App\Http\Middleware\EnsureTeamMembership;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public website
|--------------------------------------------------------------------------
*/

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('about', [PageController::class, 'about'])->name('about');
Route::get('services', [PageController::class, 'services'])->name('services');
Route::get('kitchen-countertops', [PageController::class, 'kitchens'])->name('kitchens');
Route::get('tombstones-memorials', [PageController::class, 'memorials'])->name('memorials');
Route::get('portfolio', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('portfolio/{project}', [PortfolioController::class, 'show'])->name('portfolio.show');
Route::get('stone-collection', [StoneController::class, 'index'])->name('stones.index');
Route::get('blog', [PostController::class, 'index'])->name('blog.index');
Route::get('blog/{post}', [PostController::class, 'show'])->name('blog.show');
Route::get('contact', [PageController::class, 'contact'])->name('contact');
Route::get('request-a-quote', [QuoteRequestController::class, 'create'])->name('quote.create');
Route::post('request-a-quote', [QuoteRequestController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('quote.store');
Route::get('privacy-policy', [PageController::class, 'privacy'])->name('privacy');
Route::get('terms-and-conditions', [PageController::class, 'terms'])->name('terms');

Route::get('sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');
Route::get('robots.txt', [SitemapController::class, 'robots'])->name('robots');

/*
|--------------------------------------------------------------------------
| Admin content management (authenticated)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::redirect('/', '/admin/quote-requests')->name('home');

    Route::get('quote-requests', [AdminQuoteRequestController::class, 'index'])->name('quotes.index');
    Route::get('quote-requests/{quoteRequest}', [AdminQuoteRequestController::class, 'show'])->name('quotes.show');
    Route::patch('quote-requests/{quoteRequest}', [AdminQuoteRequestController::class, 'update'])->name('quotes.update');
    Route::get('quote-requests/{quoteRequest}/attachments/{index}', [AdminQuoteRequestController::class, 'attachment'])->name('quotes.attachment');

    Route::resource('portfolio-projects', AdminPortfolioProjectController::class)
        ->parameters(['portfolio-projects' => 'project'])
        ->names('projects');
    Route::resource('stones', AdminStoneController::class)->names('stones');
    Route::resource('posts', AdminPostController::class)->names('posts');
    Route::resource('testimonials', AdminTestimonialController::class)->names('testimonials');
});

/*
|--------------------------------------------------------------------------
| Application dashboard (from the starter kit)
|--------------------------------------------------------------------------
*/

Route::prefix('{current_team}')
    ->middleware(['auth', 'verified', EnsureTeamMembership::class])
    ->group(function () {
        Route::get('dashboard', DashboardController::class)->name('dashboard');
    });

Route::middleware(['auth'])->group(function () {
    Route::post('invitations/{invitation}/accept', [TeamInvitationController::class, 'accept'])->name('invitations.accept');
    Route::delete('invitations/{invitation}', [TeamInvitationController::class, 'decline'])->name('invitations.decline');
});

require __DIR__.'/settings.php';
