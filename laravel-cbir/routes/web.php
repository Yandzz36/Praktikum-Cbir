<?php

use App\Http\Controllers\ImageController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('images.index');
});

// Route pencarian gambar
Route::get('/images/search', [ImageController::class, 'searchForm'])
    ->name('images.search.form');

Route::post('/images/search', [ImageController::class, 'search'])
    ->name('images.search');

// Route reindex fitur
Route::post('/images/reindex', [ImageController::class, 'reindex'])
    ->name('images.reindex');

// Route CRUD gambar
Route::resource('images', ImageController::class);
