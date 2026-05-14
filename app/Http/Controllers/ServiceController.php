<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::all();
        return view('services.index', compact('services'));
    }

    public function create()
    {
        return view('services.create');
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name'         => 'required|string|max:255',
                'description'  => 'nullable|string',
                'price'        => 'required|integer',
                'duration'     => 'required|integer',
                'category'     => 'required|string|max:255',
                'home_service' => 'boolean',
                'home_price'   => 'nullable|integer',
                'active'       => 'boolean',
                'image'        => 'nullable|image|max:2048',
            ]);

            // checkbox normalisasi
            $validated['active'] = $request->has('active');
            $validated['home_service'] = $request->has('home_service');

            if (!isset($validated['home_price']) || $validated['home_price'] === null) {
                $validated['home_price'] = 0;
            }

            // Upload ke storage/app/public/services (disk: public)
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $filename = uniqid('service_') . '.' . $image->getClientOriginalExtension();

                // path contoh: services/service_xxx.jpg
                $path = $image->storeAs('services', $filename, 'public');
                $validated['image'] = $path;
            }

            Service::create($validated);

            return redirect()
                ->route('admin.services.index')
                ->with('success', 'Service created successfully.');
        } catch (\Exception $e) {
            Log::error('Service image upload error (store): ' . $e->getMessage());
            return back()->withErrors(['image' => 'Exception: ' . $e->getMessage()]);
        }
    }

    public function edit(Service $service)
    {
        return view('services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        try {
            $validated = $request->validate([
                'name'         => 'required|string|max:255',
                'description'  => 'nullable|string',
                'price'        => 'required|integer',
                'duration'     => 'required|integer',
                'category'     => 'required|string|max:255',
                'home_service' => 'boolean',
                'home_price'   => 'nullable|integer',
                'active'       => 'boolean',
                'image'        => 'nullable|image|max:2048',
            ]);

            // checkbox normalisasi
            $validated['active'] = $request->has('active');
            $validated['home_service'] = $request->has('home_service');

            if (!isset($validated['home_price']) || $validated['home_price'] === null) {
                $validated['home_price'] = 0;
            }

            // Upload baru (hapus file lama dulu kalau ada)
            if ($request->hasFile('image')) {
                if ($service->image) {
                    Storage::disk('public')->delete($service->image);
                }

                $image = $request->file('image');
                $filename = uniqid('service_') . '.' . $image->getClientOriginalExtension();

                // path contoh: services/service_xxx.jpg
                $path = $image->storeAs('services', $filename, 'public');
                $validated['image'] = $path;
            }

            $service->update($validated);

            return redirect()
                ->route('admin.services.index')
                ->with('success', 'Service updated successfully.');
        } catch (\Exception $e) {
            Log::error('Service image upload error (update): ' . $e->getMessage());
            return back()->withErrors(['image' => 'Exception: ' . $e->getMessage()]);
        }
    }

    public function destroy(Service $service)
    {
        // Hapus file gambar kalau ada
        if ($service->image) {
            Storage::disk('public')->delete($service->image);
        }

        $service->delete();

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Service deleted successfully.');
    }
}