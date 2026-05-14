<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Booking;
use App\Models\Setting;

class PaymentController extends Controller
{
    public function show($id)
    {
        $booking = Booking::with('service')->where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $settings = Setting::pluck('value', 'key');
        
        $midtransClientKey = $settings['midtrans_client_key'] ?? '';
        $midtransEnvironment = $settings['midtrans_environment'] ?? 'sandbox';
        $isMidtransEnabled = !empty($settings['midtrans_server_key']) && !empty($midtransClientKey);
        
        return view('payment.index', compact('booking', 'midtransClientKey', 'midtransEnvironment', 'isMidtransEnabled'));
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
        $path = $request->file('payment_proof')->store('payment_proofs', 'public');
        $booking->update([
            'payment_method' => $request->payment_method,
            'payment_proof' => $path,
            'payment_status' => 'pending',
        ]);
        return redirect()->route('payment.success', ['id' => $booking->id])->with('success', 'Payment received!');
    }
}
