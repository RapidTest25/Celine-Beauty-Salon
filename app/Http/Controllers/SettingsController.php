<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::all();
        return view('admin.settings', compact('settings'));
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
}
