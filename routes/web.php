<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BubbleSortController;
use App\Http\Controllers\ComplexityController;

// Route untuk halaman utama bubble sort
Route::get('/', [BubbleSortController::class, 'index'])->name('bubble_sort.index');
Route::post('/sort', [BubbleSortController::class, 'sort'])->name('bubble_sort.sort');

