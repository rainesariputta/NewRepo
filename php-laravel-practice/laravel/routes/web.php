<?php

use App\Http\Controllers\HistoryController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\NumbersController;
use App\Http\Controllers\PracticeController;
use App\Http\Controllers\ReceiptController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ReceiptController::class, 'index'])->name('receipt');
Route::post('/receipt', [ReceiptController::class, 'save'])->name('receipt.save');

Route::get('/hotel', [HotelController::class, 'index'])->name('hotel');
Route::post('/hotel', [HotelController::class, 'book'])->name('hotel.book');

Route::get('/numbers', [NumbersController::class, 'index'])->name('numbers');
Route::get('/practice', [PracticeController::class, 'index'])->name('practice');
Route::get('/history', [HistoryController::class, 'index'])->name('history');
