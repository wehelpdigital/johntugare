<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/digital-marketing', [PageController::class, 'marketing'])->name('marketing');
Route::get('/game-development', [PageController::class, 'games'])->name('games');
Route::get('/agricultural-technology', [PageController::class, 'agriculture'])->name('agriculture');
Route::get('/resource-speaker', [PageController::class, 'speaking'])->name('speaking');
Route::get('/work-with-john', [PageController::class, 'workWithMe'])->name('work-with-me');
Route::permanentRedirect('/games', '/game-development');
Route::permanentRedirect('/agriculture', '/agricultural-technology');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/custom-ai-developer-philippines', [PageController::class, 'philippines'])->name('location.philippines');
Route::get('/ai-developer-southeast-asia', [PageController::class, 'southeastAsia'])->name('location.sea');

Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');

Route::get('/work', [ProjectController::class, 'index'])->name('work.index');
Route::get('/work/{slug}', [ProjectController::class, 'show'])->name('work.show');

Route::get('/insights', [PostController::class, 'index'])->name('insights.index');
Route::get('/insights/{slug}', [PostController::class, 'show'])->name('insights.show');

Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:contact')->name('contact.store');

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');
Route::get('/llms.txt', [SeoController::class, 'llms'])->name('llms');
Route::get('/llms-full.txt', [SeoController::class, 'llmsFull'])->name('llms.full');
