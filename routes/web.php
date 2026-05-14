<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminDashboardController;
use App\Models\PaymentMethod;
use App\Models\Service;
use Illuminate\Support\Facades\DB;
// use App\Http\Controllers\GalleryController; // removed

Route::get('/', function () {
    $services = Service::where('active', true)->get();
    $categories = ['All', 'Hair', 'Skincare', 'Nails', 'Beauty'];
    $testimonials = \App\Models\Review::with('user')->where('status', 'approved')->latest()->take(6)->get();
    $galleries = \App\Models\Gallery::whereNotNull('before_image')->orWhereNotNull('after_image')->orderByDesc('created_at')->get();
    $galleryCategories = collect($galleries)->pluck('category')->unique()->filter()->values()->all();
    return view('landing', compact('services', 'categories', 'testimonials', 'galleries', 'galleryCategories'));
});

Route::get('/dashboard', function () {
    $user = Auth::user();
    if ($user && $user->role === 'admin') {
        return redirect()->route('dashboard.admin');
    }
    // Ambil data booking user dari database
    $bookings = \App\Models\Booking::where('user_id', $user->id)->with('service')->orderByDesc('date')->get();
    
    // Ambil data voucher yang aktif
    $vouchers = \App\Models\Voucher::where('active', true)
        ->where('valid_until', '>=', \Carbon\Carbon::now())
        ->where(function($query) {
            $query->whereNull('usage_limit')
                  ->orWhereColumn('used_count', '<', 'usage_limit');
        })
        ->orderBy('created_at', 'desc')
        ->get();
    
    return view('dashboard.user', compact('bookings', 'vouchers'));
})->middleware(['auth', 'verified'])->name('dashboard');

// Admin dashboard routes
Route::get('/admin/dashboard', [App\Http\Controllers\AdminDashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'admin_only'])
    ->name('dashboard.admin');

// Test route for debugging
Route::get('/test/admin', function () {
    try {
        $controller = new \App\Http\Controllers\AdminDashboardController();
        $result = $controller->index();
        $data = $result->getData();
        
        return response()->json([
            'status' => 'success',
            'revenue' => number_format($data['revenue']),
            'totalBookings' => $data['totalBookings'],
            'message' => 'Controller working correctly'
        ]);
    } catch (Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ], 500);
    }
})->middleware(["auth", "admin_only"]);

// Admin test dashboard route
Route::get('/admin/dashboard-test', function() {
    return view('dashboard.test');
})->middleware(['auth', 'verified', 'admin_only'])->name('admin.dashboard.test');

// Admin validation routes
Route::post('/admin/validate-payment/{bookingId}', [App\Http\Controllers\AdminDashboardController::class, 'validatePayment'])
    ->middleware(['auth', 'verified', 'admin_only'])
    ->name('admin.validate.payment');

Route::get('/admin', function () {
    return redirect()->route('dashboard.admin');
})->middleware(['auth', 'admin_only']);

Route::get("/admin/testing-revenue", [App\Http\Controllers\AdminDashboardController::class, "testingRevenue"])->middleware(["auth", "admin_only"]);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/profile/settings', function () {
    return view('profile.settings');
})->middleware(['auth']);

// Route booking sukses harus di atas!
Route::get('/booking/success', function () {
    abort(404);
});

// Baru setelah itu route detail booking
Route::middleware(['auth'])->group(function () {
    // Form booking baru
    Route::get('/booking/create', [BookingController::class, 'create'])->name('booking.create');
    // Simpan booking
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    // Detail booking (dummy)
    Route::get('/booking/{id}', [BookingController::class, 'show'])->name('booking.show');
    // Cancel booking (dummy)
    Route::post("/booking/{id}/cancel", function ($id) {
        $booking = \App\Models\Booking::where("id", $id)->where("user_id", \Illuminate\Support\Facades\Auth::id())->firstOrFail();
        if ($booking->status === "pending") {
            $booking->update(["status" => "cancelled"]);
            if ($booking->voucher_code) {
                $voucher = \App\Models\Voucher::where("code", $booking->voucher_code)->first();
                if ($voucher && $voucher->used_count > 0) {
                    $voucher->decrement("used_count");
                }
            }
            return back()->with("success", "Booking berhasil dibatalkan.");
        }
        return back()->with("error", "Booking tidak dapat dibatalkan.");
    })->name("booking.cancel");
});

Route::middleware(['auth'])->group(function () {
    Route::get('/payment/{id}', [App\Http\Controllers\PaymentController::class, 'show'])->name('payment.show');
    Route::post('/payment/{id}', [App\Http\Controllers\PaymentController::class, 'store'])->name('payment.pay');
    Route::get('/success/{id}', [App\Http\Controllers\PaymentController::class, 'success'])->name('payment.success');
    Route::get("/payment/midtrans/finish/{id}", [App\Http\Controllers\MidtransController::class, "finish"])->name("payment.midtrans.finish");
    Route::post("/payment/midtrans/charge/{id}", [App\Http\Controllers\MidtransController::class, "charge"])->name("payment.midtrans.charge");
    Route::get("/payment/midtrans/status/{id}", [App\Http\Controllers\MidtransController::class, "checkStatus"])->name("payment.midtrans.status");
    
    // User Voucher Routes
    Route::get('/vouchers', [App\Http\Controllers\VoucherController::class, 'index'])->name('vouchers.index');
    Route::get('/vouchers/{voucher}', [App\Http\Controllers\VoucherController::class, 'show'])->name('vouchers.show');
    Route::post('/vouchers/copy', [App\Http\Controllers\VoucherController::class, 'copy'])->name('vouchers.copy');
});

// Semua route admin (prefix /admin) hanya untuk admin
Route::middleware(['auth', 'verified', 'admin_only'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Fallback for GET /admin/services/{service}
        Route::get('services/{service}', function () {
            return redirect()->route('admin.services.index');
        });
        Route::resource('services', ServiceController::class)->except(['show']);
        Route::resource('users', App\Http\Controllers\UserController::class)->except(['show', 'create', 'edit']);
        Route::resource('bookings', App\Http\Controllers\BookingController::class)->except(['show']);
        Route::resource('reviews', App\Http\Controllers\ReviewController::class)->except(['show']);
        Route::resource('payment-methods', App\Http\Controllers\PaymentMethodController::class)->except(['show']);
        Route::resource('booking-times', App\Http\Controllers\BookingTimeController::class)->except(['show']);
        // Ganti ke controller
        Route::get('/settings', [App\Http\Controllers\SettingsController::class, 'index'])->name('settings');
        Route::post('/settings', [App\Http\Controllers\SettingsController::class, 'store'])->name('settings.store');
        Route::patch('/settings/{id}', [App\Http\Controllers\SettingsController::class, 'update'])->name('settings.update');
        Route::post("/settings/midtrans", [App\Http\Controllers\SettingsController::class, "updateMidtrans"])->name("settings.midtrans.update");
        // Fallback for GET /admin/bookings/{booking}
        Route::get('bookings/{booking}', function () {
            return redirect()->route('admin.bookings.index');
        });
    });

// Admin Gallery Management
Route::middleware(['auth', 'admin_only'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('gallery-management', [App\Http\Controllers\AdminGalleryController::class, 'index'])->name('gallery-management.index');
    Route::get('gallery-management/create', [App\Http\Controllers\AdminGalleryController::class, 'create'])->name('gallery-management.create');
    Route::post('gallery-management', [App\Http\Controllers\AdminGalleryController::class, 'store'])->name('gallery-management.store');
    Route::get('gallery-management/{gallery}/edit', [App\Http\Controllers\AdminGalleryController::class, 'edit'])->name('gallery-management.edit');
    Route::patch('gallery-management/{gallery}', [App\Http\Controllers\AdminGalleryController::class, 'update'])->name('gallery-management.update');
    Route::delete('gallery-management/{gallery}', [App\Http\Controllers\AdminGalleryController::class, 'destroy'])->name('gallery-management.destroy');
    
    // Stylist Management
    Route::get('stylist-management', [App\Http\Controllers\AdminStylistController::class, 'index'])->name('stylist-management.index');
    Route::get('stylist-management/create', [App\Http\Controllers\AdminStylistController::class, 'create'])->name('stylist-management.create');
    Route::post('stylist-management', [App\Http\Controllers\AdminStylistController::class, 'store'])->name('stylist-management.store');
    Route::get('stylist-management/{stylist}/edit', [App\Http\Controllers\AdminStylistController::class, 'edit'])->name('stylist-management.edit');
    Route::patch('stylist-management/{stylist}', [App\Http\Controllers\AdminStylistController::class, 'update'])->name('stylist-management.update');
    Route::delete('stylist-management/{stylist}', [App\Http\Controllers\AdminStylistController::class, 'destroy'])->name('stylist-management.destroy');
    
    // Voucher Management
    Route::resource('voucher-management', App\Http\Controllers\AdminVoucherController::class)->parameters([
        'voucher-management' => 'voucher'
    ]);
    Route::post('voucher/validate', [App\Http\Controllers\AdminVoucherController::class, 'validateVoucher'])->name('voucher.validate');
});

// Public voucher validation route without CSRF  
Route::post('/validate-voucher-public', function (Request $request) {
    try {
        $request->validate([
            'code' => 'required|string',
            'amount' => 'required|numeric|min:0',
        ]);

        $voucher = \App\Models\Voucher::where('code', $request->code)->first();

        if (!$voucher) {
            return response()->json(['valid' => false, 'message' => 'Voucher code not found.']);
        }

        // Inline validation instead of model method
        $now = \Carbon\Carbon::now();
        $isValid = $voucher->active 
            && $voucher->valid_from <= $now
            && $voucher->valid_until >= $now
            && ($voucher->usage_limit === null || $voucher->used_count < $voucher->usage_limit)
            && $request->amount >= $voucher->min_amount;

        if (!$isValid) {
            return response()->json(['valid' => false, 'message' => 'Voucher is not valid or has expired.']);
        }

        // Calculate discount
        $discount = 0;
        if ($voucher->type === 'percentage') {
            $discount = ($request->amount * $voucher->value) / 100;
        } else {
            $discount = min($voucher->value, $request->amount);
        }

        $finalAmount = $request->amount - $discount;

        return response()->json([
            'valid' => true,
            'voucher' => [
                'code' => $voucher->code,
                'name' => $voucher->name,
                'discount' => $discount,
                'formatted_discount' => $voucher->type === 'percentage' ? $voucher->value . '%' : 'Rp ' . number_format($voucher->value, 0, ',', '.'),
                'final_amount' => $finalAmount,
            ]
        ]);
    } catch (\Exception $e) {
        return response()->json(['valid' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
})->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);

// Public API routes - outside web middleware group
Route::post('/api/validate-voucher', [App\Http\Controllers\AdminVoucherController::class, 'validateVoucher'])
    ->middleware('api');

// Test route to create voucher
Route::get('/test-create-voucher', function () {
    try {
        // Check if voucher already exists
        $existing = \App\Models\Voucher::where('code', 'SUMMER25')->first();
        if ($existing) {
            return response()->json(['success' => true, 'message' => 'Voucher already exists', 'voucher' => $existing]);
        }
        
        $voucher = \App\Models\Voucher::create([
            'code' => 'SUMMER25',
            'name' => 'Summer Discount',
            'description' => 'Summer special discount',
            'type' => 'percentage',
            'value' => 25,
            'min_amount' => 100000,
            'usage_limit' => 100,
            'valid_from' => now(),
            'valid_until' => now()->addMonths(3),
            'active' => true
        ]);
        return response()->json(['success' => true, 'voucher' => $voucher]);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'error' => $e->getMessage()]);
    }
});

// Debug route to test voucher validation without CSRF
Route::get('/test-voucher/{code}', function ($code) {
    try {
        $voucher = \App\Models\Voucher::where('code', $code)->first();
        if (!$voucher) {
            return response()->json(['found' => false, 'message' => 'Voucher not found']);
        }
        
        $testAmount = 200000;
        $isValid = $voucher->checkIfValid($testAmount);
        $discount = $voucher->calculateDiscount($testAmount);
        
        return response()->json([
            'found' => true,
            'voucher' => $voucher,
            'is_valid' => $isValid,
            'test_amount' => $testAmount,
            'discount' => $discount,
            'formatted_discount' => $voucher->formatted_discount
        ]);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()]);
    }
});

// Legal pages
Route::get("/terms-of-service", function () { return view("legal.terms"); })->name("terms");
Route::get("/privacy-policy", function () { return view("legal.privacy"); })->name("privacy");

require __DIR__.'/auth.php';
