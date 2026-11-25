<?php

use App\Http\Controllers\PublicPropertyController;
use App\Http\Controllers\SeoController;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

Route::get('/', [PublicPropertyController::class, 'index'])->name('home');
Route::get('/rentals', [PublicPropertyController::class, 'index'])->name('properties.index');
Route::get('/rentals/{slug}', [PublicPropertyController::class, 'show'])->name('properties.show');
Route::post('/inquiries', [PublicPropertyController::class, 'storeInquiry'])->name('inquiries.store');
