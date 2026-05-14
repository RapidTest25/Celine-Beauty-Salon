<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use Illuminate\Http\Request;
use Carbon\Carbon;

class VoucherController extends Controller
{
    public function index()
    {
        $vouchers = Voucher::where('active', true)
            ->where('valid_until', '>=', Carbon::now())
            ->where(function($query) {
                $query->whereNull('usage_limit')
                      ->orWhereColumn('used_count', '<', 'usage_limit');
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('vouchers.index', compact('vouchers'));
    }

    public function show(Voucher $voucher)
    {
        if (!$voucher->active || $voucher->valid_until < Carbon::now()) {
            abort(404, 'Voucher not found or expired');
        }

        return view('vouchers.show', compact('voucher'));
    }

    public function copy(Request $request)
    {
        $voucherCode = $request->input('code');
        
        return response()->json([
            'success' => true,
            'message' => 'Voucher code copied to clipboard!',
            'code' => $voucherCode
        ]);
    }
}
