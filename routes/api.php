<?php

use App\Http\Controllers\Api\CatalogController;
use Illuminate\Support\Facades\Route;

// Served under /api (prefix added automatically by bootstrap/app.php)
Route::get('/catalog', [CatalogController::class, 'index'])->name('api.catalog');
