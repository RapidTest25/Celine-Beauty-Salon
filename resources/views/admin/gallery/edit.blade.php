@extends('layouts.admin')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded-xl shadow p-8 mt-8">
    <h1 class="text-2xl font-bold mb-6 bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">Edit Gallery Image</h1>
    <form action="{{ route('admin.gallery.update', $gallery->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')
        <div>
            <label class="block font-semibold mb-1">Title</label>
            <input type="text" name="title" class="w-full border rounded px-3 py-2" value="{{ $gallery->title }}" required>
        </div>
        <div>
            <label class="block font-semibold mb-1">Category</label>
            <input type="text" name="category" class="w-full border rounded px-3 py-2" value="{{ $gallery->category }}" required>
        </div>
        <div>
            <label class="block font-semibold mb-1">Image</label>
            <input type="file" name="image" class="w-full border rounded px-3 py-2">
            @if($gallery->image)
            <img src="{{ asset('storage/galleries/' . $gallery->image) }}" alt="{{ $gallery->title }}" class="w-32 h-32 object-cover rounded-lg border mt-2" />
            @endif
        </div>
        <div>
            <label class="block font-semibold mb-1">Description</label>
            <textarea name="description" class="w-full border rounded px-3 py-2">{{ $gallery->description }}</textarea>
        </div>
        <div class="flex gap-2 mt-4">
            <button type="submit" class="bg-gradient-to-r from-pink-500 to-purple-500 text-white px-6 py-2 rounded-lg font-semibold shadow hover:from-pink-600 hover:to-purple-700 transition">Update</button>
            <a href="{{ route('admin.gallery.index') }}" class="px-6 py-2 rounded-lg border font-semibold text-pink-500 bg-white shadow">Cancel</a>
        </div>
    </form>
</div>
@endsection