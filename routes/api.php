<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminVoucherController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Voucher validation endpoint without CSRF protection
Route::post('/validate-voucher', [AdminVoucherController::class, 'validateVoucher']);

// Midtrans notification webhook
Route::post('/midtrans/notification', [App\Http\Controllers\MidtransController::class, 'notification']);

// Booking availability check
Route::post('/booking/check-availability', [App\Http\Controllers\BookingController::class, 'checkAvailability']);
