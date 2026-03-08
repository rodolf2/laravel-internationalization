<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Session;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');

Route::get('/language/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'tl', 'ceb'])) {
        Session::put('locale', $locale);
    }
    return redirect()->back();
})->name('language.switch');