<?php

use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/orarend', 'schedule')->name('schedule');
Route::post('/foglalas', [BookingController::class, 'store'])->name('bookings.store');
