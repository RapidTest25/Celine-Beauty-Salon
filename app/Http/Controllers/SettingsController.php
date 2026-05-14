<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::all();
        $midtransSettings = Setting::whereIn('key', [
            'midtrans_server_key',
            'midtrans_client_key',
            'midtrans_merchant_id',
            'midtrans_environment',
        ])->pluck('value', 'key');
        
        return view('admin.settings', compact('settings', 'midtransSettings'));
    }

    public function update(Request $request, $id)
    {
        $setting = Setting::findOrFail($id);
        $request->validate([
            'value' => 'required|string',
        ]);
        $setting->value = $request->value;
        $setting->save();
        return redirect()->route('admin.settings')->with('success', 'Setting updated successfully!');
    }

    public function store(Request $request)
    {
        $request->validate([
            'key' => 'required|string|unique:settings,key',
            'value' => 'required|string',
        ]);
        Setting::create($request->only('key', 'value'));
        return redirect()->route('admin.settings')->with('success', 'Setting added successfully!');
    }

    public function updateMidtrans(Request $request)
    {
        $request->validate([
            'midtrans_server_key' => 'nullable|string',
            'midtrans_client_key' => 'nullable|string',
            'midtrans_merchant_id' => 'nullable|string',
            'midtrans_environment' => 'required|in:sandbox,production',
        ]);

        $keys = ['midtrans_server_key', 'midtrans_client_key', 'midtrans_merchant_id', 'midtrans_environment'];

        foreach ($keys as $key) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $request->input($key, '')]
            );
        }

        return redirect()->route('admin.settings')->with('success', 'Midtrans settings updated successfully!');
    }
}
