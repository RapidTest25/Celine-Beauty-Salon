<?php

namespace App\Http\Controllers;

use App\Models\Stylist;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class AdminStylistController extends Controller
{
    public function index()
    {
        $stylists = Stylist::orderBy('created_at', 'desc')->get();
        return view('admin.stylist-management.index', compact('stylists'));
    }

    public function create()
    {
        $services = Service::where('active', true)->get();
        return view('admin.stylist-management.create', compact('services'));
    }

    public function store(Request $request)
    {
        Log::info('Store stylist called', ['data' => $request->all()]);
        
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:stylists,email',
                'phone' => 'nullable|string|max:20',
                'specialty' => 'required|string|max:255',
                'bio' => 'nullable|string',
                'experience_years' => 'required|integer|min:0',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'available_services' => 'nullable|array',
                'available_services.*' => 'exists:services,id'
            ]);
            
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = uniqid('stylist_') . '.' . $image->getClientOriginalExtension();
                $image->storeAs('stylists', $imageName, 'public');
                $validated['image'] = $imageName;
                Log::info('Image stored', ['filename' => $imageName]);
            }
            
            $stylist = Stylist::create($validated);
            Log::info('Stylist created', ['stylist' => $stylist]);
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'stylist' => $stylist]);
            }
            
            return redirect()->route('admin.stylist-management.index')->with('success', 'Stylist berhasil ditambahkan!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation error', ['errors' => $e->errors()]);
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['errors' => $e->errors()], 422);
            }
            throw $e;
        } catch (\Exception $e) {
            Log::error('Stylist store error: ' . $e->getMessage());
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['errors' => ['general' => 'Terjadi kesalahan saat menyimpan data.']], 500);
            }
            throw $e;
        }
    }

    public function show(Stylist $stylist)
    {
        return view('admin.stylist-management.show', compact('stylist'));
    }

    public function edit(Stylist $stylist)
    {
        $services = Service::where('active', true)->get();
        return view('admin.stylist-management.edit', compact('stylist', 'services'));
    }

    public function update(Request $request, Stylist $stylist)
    {
        Log::info('Update stylist called', ['id' => $stylist->id, 'data' => $request->all()]);
        
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:stylists,email,' . $stylist->id,
                'phone' => 'nullable|string|max:20',
                'specialty' => 'required|string|max:255',
                'bio' => 'nullable|string',
                'experience_years' => 'required|integer|min:0',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'available_services' => 'nullable|array',
                'available_services.*' => 'exists:services,id'
            ]);
            
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($stylist->image) {
                    Storage::disk('public')->delete('stylists/' . $stylist->image);
                    Log::info('Old image deleted', ['filename' => $stylist->image]);
                }
                
                $image = $request->file('image');
                $imageName = uniqid('stylist_') . '.' . $image->getClientOriginalExtension();
                $image->storeAs('stylists', $imageName, 'public');
                $validated['image'] = $imageName;
                Log::info('New image stored', ['filename' => $imageName]);
            }
            
            $stylist->update($validated);
            Log::info('Stylist updated successfully', ['stylist' => $stylist]);
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'stylist' => $stylist]);
            }
            
            return redirect()->route('admin.stylist-management.index')->with('success', 'Stylist berhasil diperbarui!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation error in update', ['errors' => $e->errors()]);
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['errors' => $e->errors()], 422);
            }
            throw $e;
        } catch (\Exception $e) {
            Log::error('Stylist update error: ' . $e->getMessage());
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['errors' => ['general' => 'Terjadi kesalahan saat memperbarui data.']], 500);
            }
            throw $e;
        }
    }

    public function destroy(Request $request, Stylist $stylist)
    {
        Log::info('Destroy stylist called', ['stylist_id' => $stylist->id]);
        
        try {
            if ($stylist->image) {
                Storage::disk('public')->delete('stylists/' . $stylist->image);
                Log::info('Image deleted', ['filename' => $stylist->image]);
            }
            
            $stylist->delete();
            Log::info('Stylist deleted successfully');
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true]);
            }
            
            return redirect()->route('admin.stylist-management.index')->with('success', 'Stylist berhasil dihapus!');
        } catch (\Exception $e) {
            Log::error('Stylist delete error: ' . $e->getMessage());
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['errors' => ['general' => 'Terjadi kesalahan saat menghapus data.']], 500);
            }
            throw $e;
        }
    }
}
