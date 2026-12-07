<?php

use App\Http\Controllers\Admin\BorrowRequestController as AdminBorrowRequestController;
use App\Http\Controllers\Admin\EquipmentController as AdminEquipmentController;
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

// M5 — Admin area (catalog CRUD + request status management)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/equipment')->name('home');

    Route::resource('equipment', AdminEquipmentController::class)->except(['show']);

    Route::get('/requests', [AdminBorrowRequestController::class, 'index'])->name('requests.index');
    Route::get('/requests/{borrowRequest}', [AdminBorrowRequestController::class, 'show'])->name('requests.show');
    Route::patch('/requests/{borrowRequest}/status', [AdminBorrowRequestController::class, 'updateStatus'])->name('requests.status');
});
