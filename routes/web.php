<?php

use App\Http\Controllers\BorrowRequestController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/about', 'about')->name('about');
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog');
Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/borrow', [BorrowRequestController::class, 'create'])->name('borrow.create');
Route::post('/borrow', [BorrowRequestController::class, 'store'])->name('borrow.store');
Route::get('/borrow/status/{reference_no?}', [BorrowRequestController::class, 'status'])->name('borrow.status');