<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Form post
Route::post('/contact/send', [ContactController::class, 'send'])
    ->middleware('throttle:10,1') // 10 requests per minute
    ->name('contact.send');

// Optional simple pages (edit later)
Route::view('/privacy', 'pages.privacy')->name('privacy');
Route::view('/terms', 'pages.terms')->name('terms');