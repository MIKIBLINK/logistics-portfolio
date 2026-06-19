<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LogisticsController;

// 1. Core Ecosystem Landing Route
Route::get('/', [HomeController::class, 'index'])->name('home');

// 2. Integrated Brand Portfolio Architecture
Route::get('/about', [LogisticsController::class, 'about'])->name('about');
Route::get('/services', [LogisticsController::class, 'services'])->name('services');
Route::get('/safety', [LogisticsController::class, 'safety'])->name('safety');
Route::get('/partners', [LogisticsController::class, 'partners'])->name('partners');
Route::get('/contact', [LogisticsController::class, 'contact'])->name('contact');

// 3. Operational Input Vectors
Route::post('/contact/inquiry', [LogisticsController::class, 'submitInquiry'])->name('contact.inquiry');

// 4. Localization Toggle Vector
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'kh'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('lang.switch');
