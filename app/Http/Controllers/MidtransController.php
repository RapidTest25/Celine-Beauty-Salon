<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\CoreApi;
use Midtrans\Notification;
use Midtrans\Transaction;

class MidtransController extends Controller
{
    private function configureMidtrans()
    {
        $settings = Setting::pluck('value', 'key');
        
        Config::$serverKey = $settings['midtrans_server_key'] ?? '';
        Config::$clientKey = $settings['midtrans_client_key'] ?? '';
        Config::$isProduction = ($settings['midtrans_environment'] ?? 'sandbox') === 'production';
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    /**
     * Create a charge via Core API based on selected payment method
     */
    public function charge(Request $request, $bookingId)
    {
        $request->validate([
            'payment_method' => 'required|in:qris,bca_va,bni_va,bri_va,mandiri_va,permata_va',
        ]);

        $booking = Booking::with(['service', 'user'])
            ->where('id', $bookingId)
            ->where('user_id', Auth::id())
            ->where('payment_status', 'pending')
            ->firstOrFail();

        $this->configureMidtrans();

        $orderId = 'CELINE-' . $booking->id . '-' . time();
        $amount = (int) ($booking->final_price ?? $booking->original_price ?? $booking->service->price);

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $amount,
            ],
            'customer_details' => [
                'first_name' => $booking->user->name,
                'email' => $booking->user->email,
                'phone' => $booking->user->phone ?? '',
            ],
            'item_details' => [
                [
                    'id' => (string) $booking->service_id,
                    'price' => $amount,
                    'quantity' => 1,
                    'name' => substr($booking->service->name . ' - ' . $booking->stylist, 0, 50),
                ],
            ],
        ];

        $method = $request->payment_method;

        // Set payment type based on method
        if ($method === 'qris') {
            $params['payment_type'] = 'qris';
            $params['qris'] = ['acquirer' => 'gopay'];
        } elseif (in_array($method, ['bca_va', 'bni_va', 'bri_va', 'permata_va'])) {
            $params['payment_type'] = 'bank_transfer';
            $bank = str_replace('_va', '', $method);
            $params['bank_transfer'] = ['bank' => $bank];
        } elseif ($method === 'mandiri_va') {
            $params['payment_type'] = 'echannel';
            $params['echannel'] = [
                'bill_info1' => 'Payment',
                'bill_info2' => 'Celine Beauty Booking #' . $booking->id,
            ];
        }

        try {
            $response = CoreApi::charge($params);

            $booking->update([
                'midtrans_transaction_id' => $orderId,
                'midtrans_payment_type' => $method,
                'snap_token' => null,
                'payment_method' => 'midtrans_' . $method,
            ]);

            // Extract payment info based on method
            $paymentData = [
                'order_id' => $orderId,
                'method' => $method,
                'amount' => $amount,
                'status' => $response->transaction_status ?? 'pending',
            ];

            if ($method === 'qris') {
                // Get QR code URL from actions
                $qrUrl = '';
                if (isset($response->actions)) {
                    foreach ($response->actions as $action) {
                        if ($action->name === 'generate-qr-code') {
                            $qrUrl = $action->url;
                            break;
                        }
                    }
                }
                $paymentData['qr_url'] = $qrUrl;
            } elseif ($method === 'mandiri_va') {
                $paymentData['bill_key'] = $response->bill_key ?? '';
                $paymentData['biller_code'] = $response->biller_code ?? '';
            } else {
                // Bank transfer VA
                $vaNumber = '';
                if (isset($response->va_numbers) && count($response->va_numbers) > 0) {
                    $vaNumber = $response->va_numbers[0]->va_number;
                } elseif (isset($response->permata_va_number)) {
                    $vaNumber = $response->permata_va_number;
                }
                $paymentData['va_number'] = $vaNumber;
                $paymentData['bank'] = str_replace('_va', '', $method);
            }

            $paymentData['expiry_time'] = $response->expiry_time ?? null;

            return response()->json(['success' => true, 'data' => $paymentData]);
        } catch (\Exception $e) {
            Log::error('Midtrans Charge Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Check transaction status
     */
    public function checkStatus($bookingId)
    {
        $booking = Booking::where('id', $bookingId)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($booking->payment_status === 'paid') {
            return response()->json(['status' => 'paid']);
        }

        if (!$booking->midtrans_transaction_id) {
            return response()->json(['status' => 'pending']);
        }

        $this->configureMidtrans();

        try {
            $status = Transaction::status($booking->midtrans_transaction_id);
            $transactionStatus = $status->transaction_status ?? 'pending';

            if ($transactionStatus === 'settlement' || $transactionStatus === 'capture') {
                $booking->update([
                    'payment_status' => 'paid',
                    'status' => 'confirmed',
                ]);
                return response()->json(['status' => 'paid']);
            } elseif (in_array($transactionStatus, ['expire', 'cancel', 'deny'])) {
                $booking->update([
                    'payment_status' => 'failed',
                    'status' => 'cancelled',
                ]);
                return response()->json(['status' => 'failed']);
            }

            return response()->json(['status' => 'pending']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'pending']);
        }
    }

    public function finish(Request $request, $bookingId)
    {
        $booking = Booking::where('id', $bookingId)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return redirect()->route('payment.success', ['id' => $booking->id]);
    }

    public function notification(Request $request)
    {
        $this->configureMidtrans();

        try {
            $notification = new Notification();
            
            $transactionStatus = $notification->transaction_status;
            $orderId = $notification->order_id;
            $paymentType = $notification->payment_type;
            $fraudStatus = $notification->fraud_status ?? null;

            // Extract booking ID from order_id (format: CELINE-{id}-{timestamp})
            $parts = explode('-', $orderId);
            $bookingId = $parts[1] ?? null;

            if (!$bookingId) {
                Log::error('Midtrans notification: invalid order_id', ['order_id' => $orderId]);
                return response()->json(['status' => 'error'], 400);
            }

            $booking = Booking::find($bookingId);
            if (!$booking) {
                Log::error('Midtrans notification: booking not found', ['booking_id' => $bookingId]);
                return response()->json(['status' => 'error'], 404);
            }

            $booking->midtrans_payment_type = $paymentType;

            if ($transactionStatus === 'capture' || $transactionStatus === 'settlement') {
                if ($fraudStatus === 'accept' || !$fraudStatus) {
                    $booking->payment_status = 'paid';
                    $booking->payment_method = 'midtrans_' . $paymentType;
                    $booking->status = 'confirmed';
                }
            } elseif ($transactionStatus === 'pending') {
                $booking->payment_status = 'pending';
            } elseif (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
                $booking->payment_status = 'failed';
                $booking->status = 'cancelled';
                $booking->snap_token = null;
            }

            $booking->save();

            Log::info('Midtrans notification processed', [
                'order_id' => $orderId,
                'status' => $transactionStatus,
                'payment_type' => $paymentType,
                'booking_id' => $bookingId,
            ]);

            return response()->json(['status' => 'ok']);
        } catch (\Exception $e) {
            Log::error('Midtrans notification error: ' . $e->getMessage());
            return response()->json(['status' => 'error'], 500);
        }
    }
}
