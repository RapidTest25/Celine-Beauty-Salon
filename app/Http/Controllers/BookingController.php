<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\BookingTime;
use App\Models\Stylist;
use App\Models\Setting;
use App\Models\Voucher;

class BookingController extends Controller
{
    public function create()
    {
        $services = Service::where('active', true)->get();
        $stylists = Stylist::where('active', true)->get();
        $bookingTimes = BookingTime::where('active', true)->orderBy('time')->get();
        return view('booking.create', compact('services', 'stylists', 'bookingTimes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'stylist' => 'required|string',
            'location' => 'required|in:salon,home',
            'date' => 'required|date',
            'time' => 'required',
            'notes' => 'nullable|string',
            'home_address' => 'nullable|string',
            'voucher_code' => 'nullable|string',
            'voucher_discount' => 'nullable|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'final_price' => 'nullable|numeric|min:0',
        ]);
        
        $service = Service::findOrFail($request->service_id);
        $originalPrice = $request->original_price ?: ($request->location === 'home' ? $service->home_price : $service->price);
        
        // Calculate final price with voucher discount
        $voucherDiscount = $request->voucher_discount ?? 0;
        $finalPrice = $request->final_price ?: max(0, $originalPrice - $voucherDiscount);
        
        // Log untuk debugging
        Log::info('Booking creation data:', [
            'original_price' => $originalPrice,
            'voucher_discount' => $voucherDiscount,
            'final_price' => $finalPrice,
            'voucher_code' => $request->voucher_code
        ]);
        
        $booking = Booking::create([
            'user_id' => Auth::id(),
            'service_id' => $service->id,
            'stylist' => $request->stylist,
            'location' => $request->location,
            'date' => $request->date,
            'time' => $request->time,
            'notes' => $request->notes,
            'status' => 'pending',
            'payment_status' => 'pending',
            'payment_method' => $request->payment_method,
            'home_address' => $request->home_address,
            'final_price' => $finalPrice,
            'voucher_code' => $request->voucher_code,
            'voucher_discount' => $voucherDiscount,
            'original_price' => $originalPrice,
        ]);
        
        // Update voucher usage if voucher was used
        if ($request->voucher_code) {
            $voucher = Voucher::where('code', $request->voucher_code)->first();
            if ($voucher) {
                $voucher->increment('used_count');
                Log::info('Voucher usage updated:', [
                    'voucher_code' => $voucher->code,
                    'used_count' => $voucher->used_count,
                    'usage_limit' => $voucher->usage_limit
                ]);
            }
        }
        
        // Simpan ID booking ke session untuk payment
        return redirect()->route('payment.show', ['id' => $booking->id]);
    }

    public function index()
    {
        $bookings = Booking::with(['user', 'service'])->orderByDesc('date')->get();
        return view('admin.bookings', compact('bookings'));
    }

    public function edit(Booking $booking)
    {
        $services = Service::where('active', true)->get();
        return view('admin.bookings_edit', compact('booking', 'services'));
    }

    public function update(Request $request, Booking $booking)
    {
        // Partial update: jika hanya status/payment_status, update langsung
        if ($request->has('status') && $request->keys() === ['_token', '_method', 'status']) {
            $request->validate([
                'status' => 'required|in:pending,confirmed,completed,cancelled',
            ]);
            $booking->update(['status' => $request->status]);
            return back()->with('success', 'Booking status updated!');
        }
        if ($request->has('payment_status') && $request->keys() === ['_token', '_method', 'payment_status']) {
            $request->validate([
                'payment_status' => 'required|in:pending,paid,failed',
            ]);
            $booking->update(['payment_status' => $request->payment_status]);
            return back()->with('success', 'Booking payment status updated!');
        }
        // Update lengkap (edit booking)
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'stylist' => 'required|string',
            'location' => 'required|in:salon,home',
            'date' => 'required|date',
            'time' => 'required',
            'notes' => 'nullable|string',
            'status' => 'required|in:pending,confirmed,completed,cancelled',
            'payment_status' => 'required|in:pending,paid,failed',
        ]);
        $booking->update($validated);
        return redirect()->route('admin.bookings.index')->with('success', 'Booking updated successfully.');
    }

    public function destroy(Booking $booking)
    {
        // If booking used a voucher, decrease the usage count
        if ($booking->voucher_code) {
            $voucher = Voucher::where('code', $booking->voucher_code)->first();
            if ($voucher && $voucher->used_count > 0) {
                $voucher->decrement('used_count');
                Log::info('Voucher usage decreased due to booking deletion:', [
                    'voucher_code' => $voucher->code,
                    'used_count' => $voucher->used_count,
                    'booking_id' => $booking->id
                ]);
            }
        }
        
        $booking->delete();
        return redirect()->route('admin.bookings.index')->with('success', 'Booking deleted successfully.');
    }

    public function show($id)
    {
        $booking = Booking::with('service')->where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $settings = Setting::pluck('value', 'key');
        return view('booking.show', compact('booking', 'settings'));
    }
}
