<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminVoucherController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Voucher validation endpoint without CSRF protection
Route::post('/validate-voucher', [AdminVoucherController::class, 'validateVoucher']);
