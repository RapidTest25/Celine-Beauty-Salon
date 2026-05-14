<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class AdminGalleryController extends Controller
{
    public function index(Request $request)
    {
        $galleries = Gallery::orderByDesc('created_at')->get();
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json($galleries);
        }
        return view('admin.gallery-management.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.gallery-management.create');
    }

    public function store(Request $request)
    {
        Log::info('Store gallery called', ['data' => $request->all(), 'files' => $request->files->all()]);
        
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'category' => 'nullable|string|max:255',
                'client' => 'nullable|string|max:255',
                'before_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
                'after_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'rating' => 'nullable|integer|min:1|max:5',
            ]);
            
            if ($request->hasFile('before_image')) {
                $before = $request->file('before_image');
                $beforeName = uniqid('before_') . '.' . $before->getClientOriginalExtension();
                $before->storeAs('gallery', $beforeName, 'public');
                $validated['before_image'] = $beforeName;
                Log::info('Before image stored', ['filename' => $beforeName]);
            }
            
            if ($request->hasFile('after_image')) {
                $after = $request->file('after_image');
                $afterName = uniqid('after_') . '.' . $after->getClientOriginalExtension();
                $after->storeAs('gallery', $afterName, 'public');
                $validated['after_image'] = $afterName;
                Log::info('After image stored', ['filename' => $afterName]);
            }
            
            $gallery = Gallery::create($validated);
            Log::info('Gallery created', ['gallery' => $gallery]);
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'gallery' => $gallery]);
            }
            
            return redirect()->route('admin.gallery-management.index')->with('success', 'Gallery image added!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation error', ['errors' => $e->errors()]);
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['errors' => $e->errors()], 422);
            }
            throw $e;
        } catch (\Exception $e) {
            Log::error('Gallery store error: ' . $e->getMessage());
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['errors' => ['general' => 'An error occurred while saving.']], 500);
            }
            throw $e;
        }
    }

    public function edit(Gallery $gallery)
    {
        return view('admin.gallery-management.edit', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        Log::info('Update gallery called', ['ajax' => $request->ajax(), 'method' => $request->method(), 'id' => $gallery->id, 'data' => $request->all()]);
        
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'category' => 'nullable|string|max:255',
                'client' => 'nullable|string|max:255',
                'before_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'after_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'rating' => 'nullable|integer|min:1|max:5',
            ]);
            
            if ($request->hasFile('before_image')) {
                // Delete old before image if exists
                if ($gallery->before_image) {
                    Storage::disk('public')->delete('gallery/' . $gallery->before_image);
                    Log::info('Old before image deleted', ['filename' => $gallery->before_image]);
                }
                $before = $request->file('before_image');
                $beforeName = uniqid('before_') . '.' . $before->getClientOriginalExtension();
                $before->storeAs('gallery', $beforeName, 'public');
                $validated['before_image'] = $beforeName;
                Log::info('New before image stored', ['filename' => $beforeName]);
            }
            
            if ($request->hasFile('after_image')) {
                // Delete old after image if exists
                if ($gallery->after_image) {
                    Storage::disk('public')->delete('gallery/' . $gallery->after_image);
                    Log::info('Old after image deleted', ['filename' => $gallery->after_image]);
                }
                $after = $request->file('after_image');
                $afterName = uniqid('after_') . '.' . $after->getClientOriginalExtension();
                $after->storeAs('gallery', $afterName, 'public');
                $validated['after_image'] = $afterName;
                Log::info('New after image stored', ['filename' => $afterName]);
            }
            
            $gallery->update($validated);
            Log::info('Gallery updated successfully', ['gallery' => $gallery]);
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'gallery' => $gallery]);
            }
            
            return redirect()->route('admin.gallery-management.index')->with('success', 'Gallery image updated!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation error in update', ['errors' => $e->errors()]);
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['errors' => $e->errors()], 422);
            }
            throw $e;
        } catch (\Exception $e) {
            Log::error('Gallery update error: ' . $e->getMessage());
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['errors' => ['general' => 'An error occurred while updating.']], 500);
            }
            throw $e;
        }
    }

    public function destroy(Request $request, Gallery $gallery)
    {
        Log::info('Destroy gallery called', ['gallery_id' => $gallery->id, 'ajax' => $request->ajax()]);
        
        try {
            if ($gallery->before_image) {
                Storage::disk('public')->delete('gallery/' . $gallery->before_image);
                Log::info('Before image deleted', ['filename' => $gallery->before_image]);
            }
            if ($gallery->after_image) {
                Storage::disk('public')->delete('gallery/' . $gallery->after_image);
                Log::info('After image deleted', ['filename' => $gallery->after_image]);
            }
            
            $gallery->delete();
            Log::info('Gallery deleted successfully', ['gallery_id' => $gallery->id]);
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true]);
            }
            
            return redirect()->route('admin.gallery-management.index')->with('success', 'Gallery image deleted!');
        } catch (\Exception $e) {
            Log::error('Gallery delete error: ' . $e->getMessage());
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['errors' => ['general' => 'An error occurred while deleting.']], 500);
            }
            throw $e;
        }
    }
}
