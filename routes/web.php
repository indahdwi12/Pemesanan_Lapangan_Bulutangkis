<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;

Route::get('/', function () {
    return redirect('/booking');
});

// ROUTE SPESIFIK
Route::get('/booking', [BookingController::class, 'index'])->name('booking.index');
Route::get('/booking/create', [BookingController::class, 'create'])->name('booking.create');
Route::post('/booking/store', [BookingController::class, 'store'])->name('booking.store');
Route::get('/booking/edit/{id}', [BookingController::class, 'edit'])->name('booking.edit');
Route::post('/booking/update/{id}', [BookingController::class, 'update'])->name('booking.update');
Route::get('/booking/delete/{id}', [BookingController::class, 'delete'])->name('booking.delete');

// ROUTE SHOW DI PALING BAWAH
Route::get('/booking/{id}', [BookingController::class, 'show'])->name('booking.show');
