<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;

// Semua jalan ada di sini
Route::get('/', [ArticleController::class, 'index'])->name('home');
Route::resource('articles', ArticleController::class);
Route::get('/profile', function () { return view('profile'); })->name('profile');
Route::get('/contact', function () { return view('contact'); })->name('contact');