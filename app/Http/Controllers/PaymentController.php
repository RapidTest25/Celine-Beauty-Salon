<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Booking;

class PaymentController extends Controller
{
    public function show($id)
    {
        $booking = Booking::with('service')->where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $paymentMethods = \App\Models\PaymentMethod::all();
        return view('payment.index', compact('booking', 'paymentMethods'));
    }

    public function success($id)
    {
        $booking = Booking::with('service')->where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        return view('booking.success', compact('booking'));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'payment_method' => 'required|string',
            'payment_proof' => 'required|image|max:5120',
        ]);
        $booking = Booking::where('id', $id)->where('user_id', Auth::id())->where('payment_status', 'pending')->firstOrFail();
        // Simpan file payment proof
        $path = $request->file('payment_proof')->store('payment_proofs', 'public');
        $method = \App\Models\PaymentMethod::find($request->payment_method);
        $booking->update([
            'payment_method' => $method ? $method->name : $request->payment_method,
            'payment_proof' => $path,
            'payment_status' => 'pending', // Menunggu konfirmasi admin
        ]);
        // Set session booking untuk success jika ingin, tapi sekarang redirect ke success/{id}
        return redirect()->route('payment.success', ['id' => $booking->id])->with('success', 'Payment received!');
    }
}
