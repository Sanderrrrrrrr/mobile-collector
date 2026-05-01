<?php

use App\Http\Controllers\MobileNumberController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MobileNumberController::class, 'index'])->name('mobile.index');
Route::post('/submit', [MobileNumberController::class, 'store'])->name('mobile.store');
Route::delete('/delete/{mobileNumber}', [MobileNumberController::class, 'destroy'])->name('mobile.destroy');
