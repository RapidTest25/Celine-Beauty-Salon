<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AdminVoucherController extends Controller
{
    public function index()
    {
        $vouchers = Voucher::orderBy('created_at', 'desc')->get();
        return view('admin.voucher-management.index', compact('vouchers'));
    }

    public function create()
    {
        return view('admin.voucher-management.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:vouchers,code|max:20',
            'name' => 'required|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:0',
            'min_amount' => 'required|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'valid_from' => 'required|date',
            'valid_until' => 'required|date|after:valid_from',
        ]);

        try {
            $voucher = Voucher::create($request->all());
            Log::info('Voucher created successfully', ['voucher_id' => $voucher->id, 'code' => $voucher->code]);
            
            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Voucher created successfully!']);
            }
            
            return back()->with('success', 'Voucher created successfully!');
        } catch (\Exception $e) {
            Log::error('Failed to create voucher', ['error' => $e->getMessage()]);
            
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Failed to create voucher.'], 500);
            }
            
            return back()->with('error', 'Failed to create voucher.');
        }
    }

    public function show(Voucher $voucher)
    {
        return view('admin.voucher-management.show', compact('voucher'));
    }

    public function edit(Voucher $voucher)
    {
        return view('admin.voucher-management.edit', compact('voucher'));
    }

    public function update(Request $request, Voucher $voucher)
    {
        $request->validate([
            'code' => 'required|max:20|unique:vouchers,code,' . $voucher->id,
            'name' => 'required|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:0',
            'min_amount' => 'required|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'valid_from' => 'required|date',
            'valid_until' => 'required|date|after:valid_from',
            'active' => 'boolean',
        ]);

        try {
            $voucher->update($request->all());
            Log::info('Voucher updated successfully', ['voucher_id' => $voucher->id, 'code' => $voucher->code]);
            
            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Voucher updated successfully!']);
            }
            
            return back()->with('success', 'Voucher updated successfully!');
        } catch (\Exception $e) {
            Log::error('Failed to update voucher', ['error' => $e->getMessage()]);
            
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Failed to update voucher.'], 500);
            }
            
            return back()->with('error', 'Failed to update voucher.');
        }
    }

    public function destroy(Voucher $voucher)
    {
        try {
            $voucherCode = $voucher->code;
            $voucher->delete();
            Log::info('Voucher deleted successfully', ['voucher_code' => $voucherCode]);
            
            if (request()->ajax()) {
                return response()->json(['success' => true, 'message' => 'Voucher deleted successfully!']);
            }
            
            return back()->with('success', 'Voucher deleted successfully!');
        } catch (\Exception $e) {
            Log::error('Failed to delete voucher', ['error' => $e->getMessage()]);
            
            if (request()->ajax()) {
                return response()->json(['success' => false, 'message' => 'Failed to delete voucher.'], 500);
            }
            
            return back()->with('error', 'Failed to delete voucher.');
        }
    }

    public function validateVoucher(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
            'amount' => 'required|numeric|min:0',
        ]);

        $voucher = Voucher::where('code', $request->code)->first();

        if (!$voucher) {
            return response()->json(['valid' => false, 'message' => 'Voucher code not found.']);
        }

        if (!$voucher->checkIfValid($request->amount)) {
            return response()->json(['valid' => false, 'message' => 'Voucher is not valid or has expired.']);
        }

        $discount = $voucher->calculateDiscount($request->amount);
        $finalAmount = $request->amount - $discount;

        return response()->json([
            'valid' => true,
            'voucher' => [
                'code' => $voucher->code,
                'name' => $voucher->name,
                'discount' => $discount,
                'formatted_discount' => $voucher->formatted_discount,
                'final_amount' => $finalAmount,
            ]
        ]);
    }
}
